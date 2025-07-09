# Appointment Coordination System

## Set up the project:
`git clone https://gitlab.hof-university.de/Daty/cloud_computing_2025.git`

`cd cloud_computing_2025`

## Docker Compose Setup:
`docker-compose up --build`

Open the website with: http://localhost/index.php   

## Kubernetes Setup (worked with minikube):


`minikube start`

#### Build the images, if you haven't done it
```
docker build -t appoint-cord -f Dockerfile .
docker build -t appoint-cord-db -f db/Dockerfile db
docker build -t custom-haproxy -f Dockerfile-haproxy .
```
```
minikube image load appoint-cord
minikube image load appoint-cord-db
minikube image load custom-haproxy
kubectl apply -f kubedep.yaml
minikube service haproxy -n appoint-cord
```

## Or through
`kubectl port-forward svc/haproxy 8080:80 -n appoint-cord`

Open the website with: http://localhost:8080/
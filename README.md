# Appointment Coordination System

## Set up the project:
`git clone https://gitlab.hof-university.de/Daty/cloud_computing_2025.git`

`cd cloud_computing_2025`
* **Install PHP dependencies:**

  `composer install`

## Docker Compose Setup:
`docker-compose up --build`

## Kubernetes Setup (worked with minikube):

```
minikube start
docker build -t appoint-cord -f Dockerfile .
docker build -t appoint-cord-db -f db/Dockerfile .
docker build -t custom-haproxy -f Dockerfile-haproxy .

minikube image load appoint-cord
minikube image load appoint-cord-db
minikube image load custom-haproxy
kubectl apply -f kubedep.yaml
minikube service haproxy -n appoint-cord```
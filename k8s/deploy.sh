#!/bin/sh

cd -P -- "$(dirname -- "$0")"/..

docker build -t konga-registry.igbimo.com/konga-stage/auth:latest -f Dockerfile.k8s . && \
docker -- push konga-registry.igbimo.com/konga-stage/auth:latest && \
kubectl delete -f k8s/staging/deployment.yaml && \
kubectl apply -f k8s/staging/deployment.yaml

pipeline {
    agent any

    parameters {
        string(name: 'DOCKERHUB_USERNAME', defaultValue: 'your-dockerhub-username', description: 'Docker Hub username')
        string(name: 'DOCKERHUB_REPOSITORY', defaultValue: 'green-basket', description: 'Docker Hub image repository')
        string(name: 'K8S_NAMESPACE', defaultValue: 'default', description: 'Kubernetes namespace')
        string(name: 'K8S_DEPLOYMENT', defaultValue: 'green-basket', description: 'Kubernetes Deployment name')
        string(name: 'K8S_CONTAINER', defaultValue: 'green-basket', description: 'Container name in Deployment')
    }

    options {
        disableConcurrentBuilds()
        timestamps()
        skipDefaultCheckout(true)
    }

    triggers {
        githubPush()
    }

    stages {
        stage('Checkout') {
            steps {
                checkout scm

                script {
                    if (params.DOCKERHUB_USERNAME == 'your-dockerhub-username' ||
                        params.DOCKERHUB_REPOSITORY == 'your-image-repository') {
                        error('Set your Docker Hub username and repository before building.')
                    }

                    env.IMAGE_NAME = "${params.DOCKERHUB_USERNAME}/${params.DOCKERHUB_REPOSITORY}"
                    env.IMAGE_TAG = "${env.BUILD_NUMBER}-${env.GIT_COMMIT.take(7)}"
                }
            }
        }

        stage('Verify Tools') {
            steps {
                sh '''
                    set -eu
                    docker --version
                    kubectl version --client
                '''
            }
        }

        stage('Build Docker Image') {
            steps {
                sh '''
                    set -eu
                    docker build --pull \
                        --tag "$IMAGE_NAME:$IMAGE_TAG" \
                        --tag "$IMAGE_NAME:latest" \
                        .
                '''
            }
        }

        stage('Login to Docker Hub') {
            steps {
                withCredentials([usernamePassword(
                    credentialsId: 'dockerhub-creds',
                    usernameVariable: 'DOCKERHUB_USER',
                    passwordVariable: 'DOCKERHUB_TOKEN'
                )]) {
                    sh '''
                        set -eu
                        mkdir -p "$WORKSPACE/.docker"
                        export DOCKER_CONFIG="$WORKSPACE/.docker"

                        printf '%s' "$DOCKERHUB_TOKEN" | \
                            docker login \
                            --username "$DOCKERHUB_USER" \
                            --password-stdin
                    '''
                }
            }
        }

        stage('Push Docker Image') {
            steps {
                sh '''
                    set -eu
                    export DOCKER_CONFIG="$WORKSPACE/.docker"

                    docker push "$IMAGE_NAME:$IMAGE_TAG"
                    docker push "$IMAGE_NAME:latest"
                '''
            }
        }

        stage('Deploy to K3s') {
            steps {
                withCredentials([file(
                    credentialsId: 'k3s-kubeconfig',
                    variable: 'KUBECONFIG'
                )]) {
                    sh '''
                        set -eu

                        kubectl set image \
                            "deployment/$K8S_DEPLOYMENT" \
                            "$K8S_CONTAINER=$IMAGE_NAME:$IMAGE_TAG" \
                            --namespace "$K8S_NAMESPACE"
                        kubectl rollout status \
                            "deployment/$K8S_DEPLOYMENT" \
                            --namespace "$K8S_NAMESPACE" \
                            --timeout=180s
                    '''
                }
            }
        }
    }

    post {
        always {
            sh 'rm -rf "$WORKSPACE/.docker"'
            deleteDir()
        }
    }
}

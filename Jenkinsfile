pipeline {
    agent any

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
            }
        }

        stage('Verify tools') {
            steps {
                sh '''
                    set -eu
                    php --version
                    composer --version
                    node --version
                    npm --version
                '''
            }
        }

        stage('Install PHP dependencies') {
            steps {
                sh '''
                    set -eu
                    composer install \
                        --no-interaction \
                        --prefer-dist \
                        --no-progress \
                        --optimize-autoloader
                '''
            }
        }

        stage('Install JavaScript dependencies') {
            steps {
                sh '''
                    set -eu
                    npm install --no-audit --no-fund
                '''
            }
        }

        stage('Prepare application') {
            steps {
                sh '''
                    set -eu
                    cp .env.example .env
                    php artisan key:generate --force
                    php artisan config:clear
                '''
            }
        }

        stage('Run tests') {
            steps {
                sh '''
                    set -eu
                    mkdir -p storage/test-results
                    php artisan test --log-junit storage/test-results/junit.xml
                '''
            }
        }

        stage('Build frontend') {
            steps {
                sh '''
                    set -eu
                    npm run build
                '''
            }
        }
    }

    post {
        always {
            junit testResults: 'storage/test-results/*.xml', allowEmptyResults: true
            archiveArtifacts artifacts: 'public/build/**', allowEmptyArchive: true
            deleteDir()
        }
    }
}

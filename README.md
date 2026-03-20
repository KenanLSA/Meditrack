# Meditrack

## Tech Stack
- Laravel
- Vue Js + Typescript + Tailwind CSS
- MySql
- Nginx
- Docker

## Running app

- Clone [repo](https://gitlab.com/neurosoft2/meditrack.git) to your working directory.

- Execute the following commands in terminal. Ensure you have PHP, composer and node installed on your system.

~~~bash
    # install composer dependencies
    composer install

    # build and run the container
    ./vendor/bin/sail build --no-cache

    # running migrations
    ./vendor/bin/sail migrate
    ./vendor/bin/sail db:seed

    # install npm packages and build
    ./vendor/bin/sail npm install
    ./vendor/bin/sail npm run build

    #running the project(detached mode to run container in bg)
    ./vendor/bin/sail up -d
    ./vendor/bin/sail npm run dev

    # stopping the container
    ./vendor/bin/sail down
~~~

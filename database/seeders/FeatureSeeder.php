<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('feature')->insert([
            [
                'name' => 'Model',
                'description' => 'The model acts as a mediator between the controller and the database. There are two ways of creating a model: The Eloquent ORM and the DB Facade. The Eloquent ORM implements the Active Record Pattern, in which a specific field is represented using a PHP Object.'
            ],
            [
                'name' => 'View',
                'description' => 'The view acts as the presentation of data in the User Interface Layer.'
            ],
            [
                'name' => 'Controller',
                'description' => 'The controllers handles all business logic that is passed by the appropriate Route. It fetches the data using either an Eloquent ORM or a DB Facade, and processes the data according to the needs of the request. It can also return the view with the data processed by it.'
            ],
            [
                'name' => 'Routes',
                'description' => 'Routes serves as the handlers that maps HTTPS requests to their specific Controllers. HTTP requests are assigned to their specific routes after passing middleware validation.'
            ],
            [
                'name' => 'Middleware',
                'description' => 'The Middleware filters, validates, and verifies HTTP Requests according to a specific set of rules. It checks for authentication and authorization, redirecting invalid HTTP requests to a specific page or error-handling method.'
            ],
            [
                'name' => 'Blade Templates',
                'description' => 'Blade Templates allows us to inject values safely in our HTML, preventing common XSS attacks. In addition it provides a powerful feature that allows template inheritance and component-based development, promoting code reusability and modularity.'
            ],
            [
                'name' => 'Migrations',
                'description' => 'Migrations allows us to define, alter, and remove database schemas programatically using PHP objects. By defining appropriate DB schemas using migrations, we can version control our database and perform actions such as updating or removing our changes to our schema.'
            ],
            [
                'name' => 'Seeders',
                'description' => 'Seeders allows us to pre-populate our Database with fixed amounts or sample data. This is effective for inserting data that are constant or testing if the database receive the correct form of data.'
            ],
            [
                'name' => 'Database',
                'description' => 'Database stores the data of the web application persistently. This is source of the model queries. In the context of the application, this is where the feature name and description are stored.'
            ],
            [
                'name' => 'Eloquent ORM',
                'description' => 'Eloquent ORM allows us to interact with our database through the use of PHP objects and Object-Oriented Patterns. Eloquent ORM simplifies data queries through the use of objects'
            ],
        ]);
    }
}

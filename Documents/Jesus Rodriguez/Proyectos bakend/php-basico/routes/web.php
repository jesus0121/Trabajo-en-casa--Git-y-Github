<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/php', function () {

    echo "<h1>************ VARIABLES Y TIPOS DE VARIABLES**********</h1><br>";
    echo "Nueva linea";

    $name = "Jesús Rodríguez";
    $age = rand(10, 60);
    $height = 1.88;
    $isLogin = (bool) rand(0, 1);

    echo "Mi nombre es $name, tengo $age años, mido $height metros:";
    echo "<br>";

    echo "************** ESTRUCTURAS DE CONTROL *********************";
    echo "<br>";

    $message = "Soy $name";
    if ($age < 18) {
        $message .= ", soy menor de edad";
    } else if ($age > 50) {
        $message .= ", soy una persona adulta.";
    } else {
        $message .= "Soy mayor de edad;";
    }

    $message .= " " . ($isLogin ? "ya " : "No ") . "esta logueado";

    //return 'HOLA';

    echo "********** FUNCIONES *****************";
    echo "<br>";
    printUserWithCallBack($name, $age, function () {
        return "hola";
    });
    echo "<br>";
    echo "<br>";

    echo "********** LISTAS Y arrays ***************";

    $products = ["Tv", "Portatil", "Teclado"];


    $teclado = ["name" => "Teclado", "price" => 205000, "marca" => "LG"];

    echo "primera lsita" .$products[0];
    echo "primeral lista" . $teclado["price"];

    echo "****************** BUCLES ******************";
    for ($i = 0; $i < count($products); $i++){
        foreach ($products as $product){
            echo $product. "<br>";
        }
    }

        echo "<br>";
        echo "<br>";

        echo "<pre>";
        print_r($_SERVER);
        echo "</pre>";
    return "HOLA";
});


function printMessage()
{
    echo "Mi nombre es Jesús";
}

function sumar($num1, $num2)
{
    return $num1 + $num2;
}

function printUserWithCallBack(string $name, int $age, callable $mylambda)
{
    echo "Soy $name y tengo $age. " . $mylambda();
}

Route::get('/example-get', function () {
    echo "<pre>";
    print_r($_GET);
    echo "</pre>";

    return "";
});


Route::get('/example-session', function () {
    session_start();
    print_r($_SESSION);
});

Route::get('/contacto', function () {
    return view ("contacto.form");

});

Route::post('/contacto/store', function (Request $request) {

    $name = $request->get('name');
    $email = $request->get('email');
    $message = $request->get('mensaje');

    echo "name". $name;
    echo "email". $email;
    echo "message". $message;


    return "";
})->name('contacto.store');



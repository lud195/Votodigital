<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserApiController extends Controller
{
    public function show($user)
    {
        $users = [
            'user0' => [
                'nombre' => 'ALMADA, CANDELA AYELÉN', 
                'edad' => 17, 
                'email' => 'candela.almada@esim.edu.ar', 
                'dni' => '48473506',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
            'user1' => [
                'nombre' => 'BERGALO, SUSANA EDIT', 
                'edad' => 17, 
                'email' => 'susana.bergalo@esim.edu.ar', 
                'dni' => '48652648',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
            'user2' => [
                'nombre' => 'CIANCIA ARIAS, LUDMILA', 
                'edad' => 17, 
                'email' => 'ludmila.ciancia@esim.edu.ar', 
                'dni' => '48827714',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
            'user3' => [
                'nombre' => 'ESPINOLA, TIAGO LEONEL', 
                'edad' => 17, 
                'email' => 'tiago.espinola@esim.edu.ar', 
                'dni' => '48825769',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
            'user4' => [
                'nombre' => 'FLORES, DANTE DANIEL', 
                'edad' => 17, 
                'email' => 'dante.flores@esim.edu.ar', 
                'dni' => '48611182',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
            'user5' => [
                'nombre' => 'JARA, JEREMIAS NAZARENO ADRIAN', 
                'edad' => 17, 
                'email' => 'jeremias.jara@esim.edu.ar', 
                'dni' => '48741153',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
            'user6' => [
                'nombre' => 'LIDBOM, SOLANGE CLARIBEL', 
                'edad' => 17, 
                'email' => 'solange.lidbom@esim.edu.ar', 
                'dni' => '48474143',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
            'user7' => [
                'nombre' => 'MANGINI, MAITENA',
                'edad' => 18,
                'email' => 'maitena.mangini@esim.edu.ar',
                'dni' => '48068101',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
            'user8' => [
                'nombre' => 'OLMEDO, GUILLERMO NICOLAS',
                'edad' => 17,
                'email' => 'guillermo.olmedo@esim.edu.ar',
                'dni' => '48826276',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
            'user9' => [
                'nombre' => 'PEREZ ZURAKOWSKI, FERNANDO NICOLAS',
                'edad' => 17,
                'email' => 'fernando.perz@esim.edu.ar',
                'dni' => '48198083',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
    
            'user11' => [
                'nombre' => 'PHANTHACHITH, LEONELA ABRIL',
                'edad' => 18,
                'email' => 'leonela.phanthachith@esim.edu.ar',
                'dni' => '48365173',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
            'user13' => [
                'nombre' => 'RAMON, ALAN BENJAMIN',
                'edad' => 18,
                'email' => 'alan.ramon@esim.edu.ar',
                'dni' => '47536438',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
            'user14' => [
                'nombre' => 'RODRÍGUEZ PUCZKO, MATÍAS JOAQUÍN', 
                'edad' => 18, 
                'email' => 'matias.rodriguez@esim.edu.ar', 
                'dni' => '48266018',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],        
            'user15' => [
                'nombre' => 'ROMERO NUÑEZ, BRISA MAYLEN', 
                'edad' => 18, 
                'email' => 'brisa.romero@esim.edu.ar', 
                'dni' => '48826140',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
    
            'user17' => [
                'nombre' => 'TORGEN, DENNISE SOFIA CHARLOTTE', 
                'edad' => 18, 
                'email' => 'dennise.torgen@esim.edu.ar', 
                'dni' => '47596341',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
            'user18' => [
                'nombre' => 'ZARZA, GABRIEL LISANDRO', 
                'edad' => 18, 
                'email' => 'gabriel.zarza@esim.edu.ar', 
                'dni' => '48546178',
                'curso' => '5to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],
    
            'user19' => [
                'nombre' => 'ARIAS, MARIA LAURA', 
                'edad' => 36, 
                'email' => 'laura.arias@esim.edu.ar', 
                'dni' => '33791198',
                'curso' => '4to',
                'mesa' => null, // la mesa se asignará automáticamente cuando inicie sesión
            ],

        

        ];

        if(array_key_exists($user, $users)) {
            return response()->json($users[$user]);
        } else {
            return response()->json(['error' => 'Usuario no encontrado']);
        }
    }
}



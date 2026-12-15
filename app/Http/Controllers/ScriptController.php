<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ScriptController extends Controller
{
    //  

    public function show($id)
    {

        $claves = [
            // ESPECIALIDADES
            ["codigo_materia" => "ESP-AGRO", "codigo_examen" => "3902"],
            ["codigo_materia" => "ESP-ANIM", "codigo_examen" => "8412"],
            ["codigo_materia" => "ESP-AUTO", "codigo_examen" => "1167"], // Sin correspondencia
            ["codigo_materia" => "ESP-BIOT", "codigo_examen" => "4829"],
            ["codigo_materia" => "ESP-ELECME", "codigo_examen" => "3504"],
            ["codigo_materia" => "ESP-ELECTR", "codigo_examen" => "3072"], // Sin correspondencia
            ["codigo_materia" => "ESP-GAMBI", "codigo_examen" => "2093"],
            ["codigo_materia" => "ESP-ININD", "codigo_examen" => "7485"],
            ["codigo_materia" => "ESP-MIND", "codigo_examen" => "4930"],
            ["codigo_materia" => "ESP-MECA", "codigo_examen" => "1729"],
            ["codigo_materia" => "ESP-PGA", "codigo_examen" => "8394"],
            ["codigo_materia" => "ESP-PIND", "codigo_examen" => "2946"],
            ["codigo_materia" => "ESP-PA", "codigo_examen" => "5861"],
            ["codigo_materia" => "PFIII-PGR", "codigo_examen" => "6125"], 
            ["codigo_materia" => "ESP-QIND", "codigo_examen" => "7846"],
            ["codigo_materia" => "ESP-SPA", "codigo_examen" => "3902"],

            // 1ER SEMESTRE TECNOLÓGICO Y GENERAL
            ["codigo_materia" => "I-PMAT", "codigo_examen" => "6482"],
            ["codigo_materia" => "I-LCOM", "codigo_examen" => "3954"],
            ["codigo_materia" => "I-CNET", "codigo_examen" => "7264"],
            ["codigo_materia" => "I-CSOC", "codigo_examen" => "4519"],
            ["codigo_materia" => "I-CDIG", "codigo_examen" => "8370"],
            ["codigo_materia" => "I-PFIH", "codigo_examen" => "5297"],

            // 3ER SEMESTRE TECNOLÓGICO
            ["codigo_materia" => "III-LCOM", "codigo_examen" => "3185"],
            ["codigo_materia" => "III-PMAT", "codigo_examen" => "7932"],
            ["codigo_materia" => "III-CNET", "codigo_examen" => "2648"],
            ["codigo_materia" => "III-PFIH", "codigo_examen" => "6851"],

            // 3ER SEMESTRE GENERAL
            ["codigo_materia" => "III-LYC-G", "codigo_examen" => "4582"],
            ["codigo_materia" => "III-PMAT-G", "codigo_examen" => "5147"],
            ["codigo_materia" => "III-ECO", "codigo_examen" => "6475"],
            ["codigo_materia" => "III-TC", "codigo_examen" => "8914"],
            ["codigo_materia" => "III-HUM", "codigo_examen" => "4639"],
            ["codigo_materia" => "III-GAT", "codigo_examen" => "6408"],
            ["codigo_materia" => "III-HC", "codigo_examen" => "5917"],

            // 5TO SEMESTRE GENERAL - TECNOLÓGICO
            ["codigo_materia" => "V-TSMA", "codigo_examen" => "7419"],
            ["codigo_materia" => "V-CHIS", "codigo_examen" => "6940"],
            ["codigo_materia" => "V-EPVI", "codigo_examen" => "4726"],
            ["codigo_materia" => "V-PROG", "codigo_examen" => "8530"],
            ["codigo_materia" => "V-SI", "codigo_examen" => "4286"],

            // 5TO SEMESTRE PROPEDÉUTICO
            ["codigo_materia" => "V-FA", "codigo_examen" => "3749"],
            ["codigo_materia" => "V-REE", "codigo_examen" => "4195"],
            ["codigo_materia" => "V-AA", "codigo_examen" => "6928"],
            ["codigo_materia" => "V-APM", "codigo_examen" => "2874"],
            ["codigo_materia" => "PV-CHCT", "codigo_examen" => "8164"],
            ["codigo_materia" => "V-DT", "codigo_examen" => "3298"],
            ["codigo_materia" => "V-IHN", "codigo_examen" => "4592"],
            ["codigo_materia" => "PV-MEOR", "codigo_examen" => "2498"],
            ["codigo_materia" => "V-MEF", "codigo_examen" => "2498"],
            ["codigo_materia" => "V-EPS", "codigo_examen" => "5849"],
            ["codigo_materia" => "V-HSP", "codigo_examen" => "7226"], // Sin correspondencia clara
            ["codigo_materia" => "PV-MEFI", "codigo_examen" => "2498"], 

            // 5TO SEMESTRE ESPECIALIDAD SyMEC
            //["codigo_materia" => "V-SyMEC", "codigo_examen" => "8923"], // clasifica
            ["codigo_materia" => "V-SyMEC", "codigo_examen" => "4319"], // diseña

            // 5TO SEMESTRE ESPECIALIDAD PROGRAMACIÓN
            ["codigo_materia" => "V-PROG-M4S1", "codigo_examen" => "7492"],
            ["codigo_materia" => "V-PROG-M4S2", "codigo_examen" => "8574"],

            ["codigo_materia" => "PFIII-PIA", "codigo_examen" => "5861"],
        ];


        $contenido = view("script", [
            "claves" => $claves,
            "parametros" => request()->query(),
        ])->render();

        return response($contenido)
            ->header('Content-Type', 'application/javascript; charset=UTF-8');
    }
}

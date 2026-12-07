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
            ["codigo_materia" => "ESP-AGRO", "codigo_examen" => "4264"],
            ["codigo_materia" => "ESP-ANIM", "codigo_examen" => "6059"],
            ["codigo_materia" => "ESP-AUTO", "codigo_examen" => "1167"],
            ["codigo_materia" => "ESP-BIOT", "codigo_examen" => "3912"],
            ["codigo_materia" => "ESP-ELECME", "codigo_examen" => "2291"],
            ["codigo_materia" => "ESP-ELECTR", "codigo_examen" => "3072"],
            ["codigo_materia" => "ESP-GAMBI", "codigo_examen" => "8785"],
            ["codigo_materia" => "ESP-ININD", "codigo_examen" => "9920"],
            ["codigo_materia" => "ESP-MIND", "codigo_examen" => "8518"],
            ["codigo_materia" => "ESP-MECA", "codigo_examen" => "8661"],
            ["codigo_materia" => "ESP-PGA", "codigo_examen" => "6250"],
            ["codigo_materia" => "ESP-PIND", "codigo_examen" => "5374"],
            ["codigo_materia" => "ESP-PA", "codigo_examen" => "4394"],
            ["codigo_materia" => "PFIII-PGR", "codigo_examen" => "9374"],
            ["codigo_materia" => "ESP-QIND", "codigo_examen" => "1507"],
            ["codigo_materia" => "ESP-SPA", "codigo_examen" => "5489"],

            // 1ER SEMESTRE TECNOLÓGICO Y GENERAL
            ["codigo_materia" => "I-PMAT", "codigo_examen" => "2710"],
            ["codigo_materia" => "I-LCOM", "codigo_examen" => "8272"],
            ["codigo_materia" => "I-CNET", "codigo_examen" => "1150"],
            ["codigo_materia" => "I-CSOC", "codigo_examen" => "9831"],
            ["codigo_materia" => "I-CDIG", "codigo_examen" => "9554"],
            ["codigo_materia" => "I-PFIH", "codigo_examen" => "1804"],

            // 3ER SEMESTRE TECNOLÓGICO
            ["codigo_materia" => "III-LCOM", "codigo_examen" => "9438"],
            ["codigo_materia" => "III-PMAT", "codigo_examen" => "5140"],
            ["codigo_materia" => "III-CNET", "codigo_examen" => "8607"],
            ["codigo_materia" => "III-PFIH", "codigo_examen" => "4389"],

            // 3ER SEMESTRE GENERAL
            ["codigo_materia" => "III-LYC-G", "codigo_examen" => "7471"],
            ["codigo_materia" => "III-PMAT-G", "codigo_examen" => "9083"],
            ["codigo_materia" => "III-ECO", "codigo_examen" => "9106"],
            ["codigo_materia" => "III-TC", "codigo_examen" => "3269"],
            ["codigo_materia" => "III-HUM", "codigo_examen" => "9074"],
            ["codigo_materia" => "III-GAT", "codigo_examen" => "9826"],
            ["codigo_materia" => "III-HC", "codigo_examen" => "3034"],

            // 5TO SEMESTRE GENERAL - TECNOLÓGICO
            ["codigo_materia" => "V-TSMA", "codigo_examen" => "2983"],
            ["codigo_materia" => "V-CHIS", "codigo_examen" => "4237"],
            ["codigo_materia" => "V-EPVI", "codigo_examen" => "1577"],
            ["codigo_materia" => "V-PROG", "codigo_examen" => "2097"],
            ["codigo_materia" => "V-SI", "codigo_examen" => "7139"],

            // 5TO SEMESTRE PROPEDÉUTICO
            ["codigo_materia" => "V-FA", "codigo_examen" => "6232"],
            ["codigo_materia" => "V-REE", "codigo_examen" => "6078"],
            ["codigo_materia" => "V-AA", "codigo_examen" => "4107"],
            ["codigo_materia" => "V-APM", "codigo_examen" => "5517"],
            ["codigo_materia" => "PV-CHCT", "codigo_examen" => "2905"],
            ["codigo_materia" => "V-DT", "codigo_examen" => "6063"],
            ["codigo_materia" => "V-IHN", "codigo_examen" => "8309"],
            ["codigo_materia" => "PV-MEOR", "codigo_examen" => "4188"],
            ["codigo_materia" => "V-MEF", "codigo_examen" => "3507"],
            ["codigo_materia" => "V-EPS", "codigo_examen" => "7069"],
            ["codigo_materia" => "V-HSP", "codigo_examen" => "7226"],
            ["codigo_materia" => "PV-MEFI", "codigo_examen" => "3507"],
            

            // 5TO SEMESTRE ESPECIALIDAD SyMEC
            //["codigo_materia" => "V-SyMEC", "codigo_examen" => "7160"],
            ["codigo_materia" => "V-SyMEC", "codigo_examen" => "7503"],

            // 5TO SEMESTRE ESPECIALIDAD PROGRAMACIÓN
            ["codigo_materia" => "V-PROG-M4S1", "codigo_examen" => "3186"],
            ["codigo_materia" => "V-PROG-M4S2", "codigo_examen" => "1430"],

            ["codigo_materia" => "PFIII-PIA", "codigo_examen" => "4394"],

            
        ];


        $contenido = view("script", [
            "claves" => $claves,
            "parametros" => request()->query(),
        ])->render();

        return response($contenido)
            ->header('Content-Type', 'application/javascript; charset=UTF-8');
    }
}

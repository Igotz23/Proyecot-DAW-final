<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Prueba;


class PruebaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Adivinanza con diferentes dificultades

        $asmakizuna = new Prueba();
        $asmakizuna->nombre_prueba = "asmakizuna";
        $asmakizuna->descripcion = "ni hasten naizenean kantari, zuhaitz guztiak dantzari; ni hasten naizenean txistuka, ateak eta leihoak korrika. Ez dakizu polita naizen ala itsusi, ezin bainauzu ikusi. Nor naiz?";
        $asmakizuna->solucion = "haizea";
        $asmakizuna->dificultad = "facil";
        $asmakizuna->save();

        $asmakizuna = new Prueba();
        $asmakizuna->nombre_prueba = "asmakizuna";
        $asmakizuna->descripcion = "kandela pilo bat argi eta argi, inork ezin ditu itzali. Pizturik daude beti, nahiz eta batzuetan ez ikusi. Zer dira?";
        $asmakizuna->solucion = "izarrak";
        $asmakizuna->dificultad = "medio";
        $asmakizuna->save();

        $asmakizuna = new Prueba();
        $asmakizuna->nombre_prueba = "asmakizuna";
        $asmakizuna->descripcion = "amak bi ditu aitak ere bai, semeak bat eta alabak hiru. Zer da?";
        $asmakizuna->solucion = "a";
        $asmakizuna->dificultad = "dificil";
        $asmakizuna->save();

        // Buscar con diferentes dificultades

        $fotos = new Prueba();
        $fotos->nombre_prueba = "bilatu";
        $fotos->descripcion = json_encode([
            'mont3.jpg',
            'calle_2_trabajo.jpg',
            'm1_sendero.jpg'
        ]);
        $fotos->solucion = "BIT";
        $fotos->dificultad = "facil";
        $fotos->save();

        $fotos = new Prueba();
        $fotos->nombre_prueba = "bilatu";
        $fotos->descripcion = json_encode([
            'm1_nuevo_coche.jpg',
            '4BC.jpg',
            'calle_2.jpg',
            'Bu5ter.jpg',
            'sopa_de_l3tras.jpg'
        ]);
        $fotos->solucion = "CYBER";
        $fotos->dificultad = "medio";
        $fotos->save();

        $fotos = new Prueba();
        $fotos->nombre_prueba = "bilatu";
        $fotos->descripcion = json_encode([
            'vistas_ventana7.jpg',
            '5cueva.jpg',
            'paseo_2.jpg',
            '8verja8.jpg',
            'grafiti_6_barrio.jpg',
            'ev3rest.jpg',
            'suelo_c4stillo.jpg',
            'bibl1oteca.jpg',
        ]);
        $fotos->solucion = "ESKAPATU";
        $fotos->dificultad = "dificil";
        $fotos->save();

        // Cifrado con diferentes dificultades

        $zifratua = new Prueba();
        $zifratua->nombre_prueba = "zifratua";
        $zifratua->descripcion = json_encode([
            '1) E H U U R J H L',
            '2) O D X',
            '1 - 2'
        ]);
        $zifratua->solucion = "0036";
        $zifratua->dificultad = "facil";
        $zifratua->save();

        $zifratua = new Prueba();
        $zifratua->nombre_prueba = "zifratua";
        $zifratua->descripcion = json_encode([
            '1) H V R',
            '2) Y L H G',
            '3) A Z A K R',
            '1 * 2 * 3'
        ]);
        $zifratua->solucion = "0210";
        $zifratua->dificultad = "medio";
        $zifratua->save();

        $zifratua = new Prueba();
        $zifratua->nombre_prueba = "zifratua";
        $zifratua->descripcion = json_encode([
            '1) 2 5 18 18 15 7 5 9 20 1 19 5 9',
            '2) 12 1 21 18 15 7 5 9 20 1 26 1 26 16 9',
            '3) 8 1 13 1 19 5 9',
            '(1 * 2) + 3'
        ]);
        $zifratua->solucion = "4888";
        $zifratua->dificultad = "dificil";
        $zifratua->save();

        // Crucigrama con diferentes dificultades

        $gurutzegrama = new Prueba();
        $gurutzegrama->nombre_prueba = "gurutzegrama";
        $gurutzegrama->descripcion = json_encode([
            'Tenperatura altukoa',
            'Irina eta ura nahastu eta labean sartu'
        ]);
        $gurutzegrama->solucion = "BUG";
        $gurutzegrama->dificultad = "facil";
        $gurutzegrama->save();

        $gurutzegrama = new Prueba();
        $gurutzegrama->nombre_prueba = "gurutzegrama";
        $gurutzegrama->descripcion = json_encode([
            'Toki batera ailegatzea',
            'Bi punturen arteko distantziari',
            'Gauza gehiago ezagutzen zaiatzea',
            'Kanpoan ibiltzeko egin den bidea'
        ]);
        $gurutzegrama->solucion = "HACKER";
        $gurutzegrama->dificultad = "medio";
        $gurutzegrama->save();

        $gurutzegrama = new Prueba();
        $gurutzegrama->nombre_prueba = "gurutzegrama";
        $gurutzegrama->descripcion = json_encode([
            'Zirkulu baten forma',
            'Gorputzaren enborraren aldeetan duzuna',
            '1984 urtean sortu zen forma ezberdineko bloke jolasa',
            'Ortzadarraren lehenengo kolorea',
            'Garbia ez dena',
            'Abestea esateko beste modu bat'
        ]);
        $gurutzegrama->solucion = "MISTERIOA";
        $gurutzegrama->dificultad = "dificil";
        $gurutzegrama->save();

        $kodea = new Prueba();
        $kodea->nombre_prueba = "kodea";
        $kodea->descripcion = "
            function descifrarCodigo_facil() { <br />
            &nbsp;&nbsp;let a = 2;<br />
            &nbsp;&nbsp;let b = 4;<br />
            &nbsp;&nbsp;let c = 0;<br />
            &nbsp;&nbsp;for (let i = 0; i< b; i++) {<br />
            &nbsp;&nbsp;&nbsp;&nbsp;c += a * i;<br />
            &nbsp;&nbsp;}<br />
            <br/>
            &nbsp;&nbsp;return c;<br />
            }
        ";
        $kodea->solucion = "12";
        $kodea->dificultad = "facil";
        $kodea->save();

        $kodea = new Prueba();
        $kodea->nombre_prueba = "kodea";
        $kodea->descripcion = "
            function descifrarCodigo_medio() { <br />
            &nbsp;&nbsp;let zenbaki1 = 5;<br />
            &nbsp;&nbsp;let zenbaki2 = 3;<br />
            &nbsp;&nbsp;let resultado = 0;<br />
            &nbsp;&nbsp;for (let i = 0; i
            < zenbaki2; i++) {<br />
            &nbsp;&nbsp;&nbsp;&nbsp;if (i % 2 === 0) {<br />
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;resultado += zenbaki1;<br />
            &nbsp;&nbsp;&nbsp;&nbsp;} else {<br />
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;resultado = zenbaki1;<br />
            &nbsp;&nbsp;&nbsp;&nbsp;}<br />
            &nbsp;&nbsp;&nbsp;&nbsp;resultado += zenbaki2 * (i % 2 === 0 ? 1 : -1);<br />
            &nbsp;&nbsp;}<br />
            &nbsp;&nbsp;return resultado;<br />
            }<br />
        ";
        $kodea->solucion = "10";
        $kodea->dificultad = "medio";
        $kodea->save();

        $kodea = new Prueba();
        $kodea->nombre_prueba = "kodea";
        $kodea->descripcion = "
            function descifrarCodigo_dificil() { <br />
            &nbsp;&nbsp;let a = 7;<br />
            &nbsp;&nbsp;let b = 3;<br />
            &nbsp;&nbsp;let resultado = 1;<br />
            &nbsp;&nbsp;for (let i = 1; i <= b; i++) {<br />
            &nbsp;&nbsp;&nbsp;&nbsp;if (i % 2 === 0) {<br />
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;resultado *= a - i;<br />
            &nbsp;&nbsp;&nbsp;&nbsp;} else {<br />
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;resultado += i * a;<br />
            &nbsp;&nbsp;&nbsp;&nbsp;}<br />
            &nbsp;&nbsp;}<br />
            &nbsp;&nbsp;return resultado;<br />
            }<br />
        ";
        $kodea->solucion = "61";
        $kodea->dificultad = "dificil";
        $kodea->save();
    }
}

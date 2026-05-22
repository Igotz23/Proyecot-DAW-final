<?php

namespace Database\Seeders;

use App\Models\Pista;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Prueba;
use Illuminate\Database\Seeder;

class PistaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $asmakizuna_facil = Prueba::where('nombre_prueba', 'asmakizuna')->where('dificultad', 'facil')->first();
        $bilatu_facil = Prueba::where('nombre_prueba', 'bilatu')->where('dificultad', 'facil')->first();
        $zifratua_facil = Prueba::where('nombre_prueba', 'zifratua')->where('dificultad', 'facil')->first();
        $gurutzegrama_facil = Prueba::where('nombre_prueba', 'gurutzegrama')->where('dificultad', 'facil')->first();
        $kodea_facil = Prueba::where('nombre_prueba', 'kodea')->where('dificultad', 'facil')->first();

        $asmakizuna_medio = Prueba::where('nombre_prueba', 'asmakizuna')->where('dificultad', 'medio')->first();
        $bilatu_medio = Prueba::where('nombre_prueba', 'bilatu')->where('dificultad', 'medio')->first();
        $zifratua_medio = Prueba::where('nombre_prueba', 'zifratua')->where('dificultad', 'medio')->first();
        $gurutzegrama_medio = Prueba::where('nombre_prueba', 'gurutzegrama')->where('dificultad', 'medio')->first();
        $kodea_medio = Prueba::where('nombre_prueba', 'kodea')->where('dificultad', 'medio')->first();

        $asmakizuna_pista = new Pista();
        $asmakizuna_pista->prueba_id = $asmakizuna_facil->id;
        $asmakizuna_pista->pista = "Ez da ikusten, baina aurpegian sentitzen da";
        $asmakizuna_pista->save();

        $asmakizuna_pista = new Pista();
        $asmakizuna_pista->prueba_id = $asmakizuna_facil->id;
        $asmakizuna_pista->pista = "Zuhaitzetako hostoak mugiarazten ditu eta batzuetan txistu egiten du";
        $asmakizuna_pista->save();

        $asmakizuna_pista = new Pista();
        $asmakizuna_pista->prueba_id = $asmakizuna_medio->id;
        $asmakizuna_pista->pista = "Gauean zerura begira";
        $asmakizuna_pista->save();


        $bilatu_pista = new Pista();
        $bilatu_pista->prueba_id = $bilatu_facil->id;
        $bilatu_pista->pista = "Irudi bakoitzak sekretuaren zati bat gordetzen du. Erreparatu xehetasunei.";
        $bilatu_pista->save();

        $bilatu_pista = new Pista();
        $bilatu_pista->prueba_id = $bilatu_facil->id;
        $bilatu_pista->pista = "Ordena ezagutzeko, begiak izenei jarri";
        $bilatu_pista->save();

        $bilatu_pista = new Pista();
        $bilatu_pista->prueba_id = $bilatu_medio->id;
        $bilatu_pista->pista = "Gordetako oroitzapenetan dago gakoa... batzuetan irudi batek letra bat baino gehiago balio du.";
        $bilatu_pista->save();


        $zifratua_pista = new Pista();
        $zifratua_pista->prueba_id = $zifratua_facil->id;
        $zifratua_pista->pista = "Galduta bazaude, bilatu zure apunteetan";
        $zifratua_pista->save();

        $zifratua_pista = new Pista();
        $zifratua_pista->prueba_id = $zifratua_facil->id;
        $zifratua_pista->pista = "Alfabetoa alderantziz jarri da";
        $zifratua_pista->save();

        $zifratua_pista = new Pista();
        $zifratua_pista->prueba_id = $zifratua_medio->id;
        $zifratua_pista->pista = "Julio CESAR";
        $zifratua_pista->save();


        $gurutzegrama_pista = new Pista();
        $gurutzegrama_pista->prueba_id = $gurutzegrama_facil->id;
        $gurutzegrama_pista->pista = "Programa batean arazo handia eragin dezakeen errore txikia";
        $gurutzegrama_pista->save();

        $gurutzegrama_pista = new Pista();
        $gurutzegrama_pista->prueba_id = $gurutzegrama_facil->id;
        $gurutzegrama_pista->pista = "Kodean zerbaitek funtzionatzen ez duenean... seguruenik hau izango da";
        $gurutzegrama_pista->save();

        $gurutzegrama_pista = new Pista();
        $gurutzegrama_pista->prueba_id = $gurutzegrama_medio->id;
        $gurutzegrama_pista->pista = "Zure ordenagailuan sartu ahal dena";
        $gurutzegrama_pista->save();


        $kodea_pista = new Pista();
        $kodea_pista->prueba_id = $kodea_facil->id;
        $kodea_pista->pista = "Pentsatu batuketa progresibo batean: zenbaki bakoitzaren bikoitza zerotik lau baino bat gutxiago arte";
        $kodea_pista->save();

        $kodea_pista = new Pista();
        $kodea_pista->prueba_id = $kodea_facil->id;
        $kodea_pista->pista = "Kodeak 2 zenbakia 0tik 3ra bitarteko balioekin biderkatzen du, eta batu egiten ditu.";
        $kodea_pista->save();

        $kodea_pista = new Pista();
        $kodea_pista->prueba_id = $kodea_medio->id;
        $kodea_pista->pista = "Baldintza batek zenbaki % 2 === 0 erabiltzen du. Par edo bako izateak eragina du";
        $kodea_pista->save();


    }
}

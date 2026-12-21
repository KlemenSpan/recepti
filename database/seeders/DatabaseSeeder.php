<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Juhe', 'Korenčkova juha', 25, 2, "3 korenčki\n500 ml zelenjavne jušne osnove\n1 žlica smetane", 'Korenje nareži in kuhaj v osnovi 20 minut. Zmešaj s paličnim mešalnikom in dodaj smetano.'],
            ['Glavne jedi', 'Špageti bolognese', 80, 4,
                "400 g špagetov\n400 g mlete govedine\n1 čebula\n1 korenček\n1 steblo zelene\n2 žlici oljčnega olja\n500 ml paradižnikove mezge\n150 ml vode\nSol in poper",
                "1. Čebulo, korenček in zeleno drobno nasekljaj. Na olju jih praži 8 minut.\n2. Dodaj meso in ga med praženjem z lopatko razdrobi. Praži, dokler ne porjavi.\n3. Prilij paradižnikovo mezgo in vodo. Soli, popraj in na šibkem ognju kuhaj približno 55 minut. Občasno premešaj.\n4. Proti koncu kuhanja omake skuhaj špagete v slanem kropu po navodilih na embalaži. Odcedi jih, premešaj z omako in postrezi."],
            ['Glavne jedi', 'Gobova rižota', 30, 2, "160 g riža\n200 g šampinjonov\n600 ml jušne osnove\n1 žlica olja", 'Gobe nareži in prepraži na olju. Dodaj riž in postopoma prilivaj vročo osnovo. Mešaj približno 20 minut, da se riž zmehča.'],
            ['Sladice', 'Palačinke', 20, 4, "250 g moke\n500 ml mleka\n2 jajci\nOlje za peko", 'Moko, mleko in jajci zmešaj v gladko maso. V naoljeno vročo ponev vlij tanko plast mase in speci na obeh straneh.'],
            ['Sladice', 'Tiramisu', 260, 6,
                "250 g sira mascarpone\n250 ml sladke smetane\n50 g sladkorja v prahu\n200 g piškotov za tiramisu\n200 ml ohlajene črne kave\n2 žlici grenkega kakava",
                "1. Smetano stepi. Mascarpone gladko zmešaj s sladkorjem in nežno vmešaj stepeno smetano.\n2. Polovico piškotov na hitro pomoči v ohlajeno kavo in jih zloži na dno posode. Premaži jih s polovico kreme.\n3. Ponovi plast namočenih piškotov in kreme. Površino poravnaj in posodo pokrij.\n4. Tiramisu pusti v hladilniku vsaj 4 ure. Tik pred serviranjem ga posuj s kakavom."],
        ];
        foreach ($data as [$name,$title,$minutes,$servings,$ingredients,$instructions]) {
            $category = Category::firstOrCreate(compact('name'));
            $category->recipes()->firstOrCreate(compact('title'), compact('minutes', 'servings', 'ingredients', 'instructions'));
        }
    }
}

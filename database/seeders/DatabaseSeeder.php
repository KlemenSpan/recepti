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
            ['Glavne jedi', 'Špageti s česnom', 15, 2, "200 g špagetov\n2 stroka česna\n3 žlice oljčnega olja", 'Špagete skuhaj po navodilih. Na olju na hitro popraži narezan česen in primešaj odcejene špagete.'],
            ['Glavne jedi', 'Gobova rižota', 30, 2, "160 g riža\n200 g šampinjonov\n600 ml jušne osnove\n1 žlica olja", 'Gobe nareži in prepraži na olju. Dodaj riž in postopoma prilivaj vročo osnovo. Mešaj približno 20 minut, da se riž zmehča.'],
            ['Sladice', 'Palačinke', 20, 4, "250 g moke\n500 ml mleka\n2 jajci\nOlje za peko", 'Moko, mleko in jajci zmešaj v gladko maso. V naoljeno vročo ponev vlij tanko plast mase in speci na obeh straneh.'],
            ['Sladice', 'Jogurt z malinami', 5, 1, "150 g jogurta\n80 g malin\n1 žlička medu", 'Maline operi in pretlači z medom. V kozarcu izmenjuj plasti jogurta in malin.'],
        ];
        foreach ($data as [$name,$title,$minutes,$servings,$ingredients,$instructions]) {
            $category = Category::firstOrCreate(compact('name'));
            $category->recipes()->firstOrCreate(compact('title'), compact('minutes', 'servings', 'ingredients', 'instructions'));
        }
    }
}

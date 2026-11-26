<?php
namespace App\Modules\Playground\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class FormController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Playground/Form');
    }

    public function autocomplete(Request $request)
    {
        $data = collect([
            ["name" => "Aquila Jimenez", "phone" => "(258) 861-1429"],
            ["name" => "Jeremy Owen", "phone" => "1-453-633-7474"],
            ["name" => "Alexander Newton", "phone" => "1-458-633-8044"],
            ["name" => "Todd Lancaster", "phone" => "1-377-834-5188"],
            ["name" => "Kirsten Parrish", "phone" => "1-777-811-5946"],
            ["name" => "Alexis Morin", "phone" => "(574) 718-7894"],
            ["name" => "Mechelle Valdez", "phone" => "(382) 335-1063"],
            ["name" => "Isabella Crane", "phone" => "(280) 365-5668"],
            ["name" => "Maile Hopkins", "phone" => "1-760-355-5208"],
            ["name" => "Sheila Case", "phone" => "(445) 331-0570"],
            ["name" => "Tara Sampson", "phone" => "(333) 534-6171"],
            ["name" => "Ezra Landry", "phone" => "(477) 366-1396"],
            ["name" => "Wanda Wright", "phone" => "(534) 778-7210"],
            ["name" => "Tyrone Durham", "phone" => "(573) 817-6872"],
            ["name" => "Jena Moses", "phone" => "1-397-388-1229"],
            ["name" => "Carol Gonzales", "phone" => "1-854-967-7816"],
            ["name" => "Ainsley Vinson", "phone" => "(971) 483-6044"],
            ["name" => "Magee Underwood", "phone" => "(334) 967-9839"],
            ["name" => "Alfreda Burt", "phone" => "(777) 483-7103"],
            ["name" => "Colton Reyes", "phone" => "1-857-987-2055"],
            ["name" => "Lydia Blevins", "phone" => "1-495-544-0946"],
            ["name" => "Kadeem Miller", "phone" => "(547) 512-5372"],
            ["name" => "Dominique Hutchinson", "phone" => "1-854-266-7899"],
            ["name" => "Jamal Ochoa", "phone" => "(350) 131-0985"],
            ["name" => "Constance Powell", "phone" => "1-358-676-2856"],
            ["name" => "Fredericka Hart", "phone" => "(348) 450-1848"],
            ["name" => "Nita Aguilar", "phone" => "(997) 675-3336"],
            ["name" => "Barrett Kirk", "phone" => "(716) 431-1062"],
            ["name" => "Sylvia Dorsey", "phone" => "1-490-795-1211"],
            ["name" => "Kermit Harrell", "phone" => "(897) 844-5258"],
        ]);

        $search = $request->input('search');

        $result = $data->filter(function (array $item, int $key) use ($search) {
            return str_contains(strtolower($item['name']), $search) || str_contains($item['phone'], $search);
        })->map(function ($item) {
            return [
                'label' => $item['name'].' ('.$item['phone'].')',
                'value' => Str::slug($item['name']),
            ];
        })->values();

        return response()->json([
            'data' => $result,
        ]);
    }
}
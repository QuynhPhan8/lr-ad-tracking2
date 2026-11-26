<?php
namespace App\Modules\TableView\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\TableView\Models\UserView;
use Illuminate\Http\Request;

class UpdateUserView extends Controller
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'integer'],
            'table_name' => ['required', 'max:255'],
            'view_title' => ['nullable', 'string', 'max:255'],
            'view_name' => ['nullable', 'string', 'max:255'],
            'filters' => ['nullable'],
            'hidden_columns' => ['nullable'],
            'sort' => ['nullable'],
            'order' => ['nullable', 'integer'],
        ]);

        UserView::updateOrCreate(
            $request->only(['user_id', 'table_name', 'view_name']),
            $request->only(['view_title', 'filters', 'sort', 'hidden_columns', 'order'])
        );
    }
}
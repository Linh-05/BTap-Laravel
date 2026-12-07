<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Food;

class FoodJoinController extends Controller
{
    public function innerJoin()
    {
        $foods = Food::join('categories', 'foods.category_id', '=', 'categories.id')
            ->select('foods.id', 'foods.name', 'foods.price', 'foods.quantity', 'categories.name as category_name')
            ->get();

        return response()->json($foods);
    }

    public function leftJoin()
    {
        $foods = Food::leftJoin('categories', 'foods.category_id', '=', 'categories.id')
            ->select('foods.id', 'foods.name', 'foods.price', 'foods.quantity', 'categories.name as category_name')
            ->get();

        return response()->json($foods);
    }

    public function joinFilter(Request $request)
    {

        $query = Food::join('categories', 'foods.category_id', '=', 'categories.id')
            ->select('foods.id', 'foods.name', 'foods.price', 'foods.quantity', 'categories.name as category_name');

        if ($request->filled('search')) {
            $query->where('foods.name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('foods.category_id', $request->category_id);
        }

        if ($request->sort == 'asc') {
            $query->orderBy('foods.price', 'asc');
        } elseif ($request->sort == 'desc') {
            $query->orderBy('foods.price', 'desc');
        } else {
            $query->orderBy('foods.created_at', 'desc');
        }

        return response()->json($query->get());
    }
}

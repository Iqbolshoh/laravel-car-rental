<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $selectedCategory = is_string($category) ? trim($category) : '';

        $cars = Car::query()
            ->when($selectedCategory !== '', function ($query) use ($selectedCategory) {
                $query->where('category', $selectedCategory);
            })
            ->orderBy('name')
            ->get();

        $categories = Car::query()->distinct()->orderBy('category')->pluck('category');

        return view('cars.index', [
            'cars' => $cars,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    public function show(Car $car)
    {
        return view('cars.show', [
            'car' => $car
        ]);
    }
}

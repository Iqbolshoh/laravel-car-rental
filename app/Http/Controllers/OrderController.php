<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Session key holding the ids of the orders placed by this visitor.
     */
    public const SESSION_KEY = 'order_ids';

    public function index(Request $request): View
    {
        $orders = Order::with('car')
            ->whereIn('id', $this->visitorOrderIds($request))
            ->latest()
            ->get();

        return view('orders.index', [
            'orders' => $orders,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'car_id' => ['required', 'integer', 'exists:cars,id'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
        ]);

        $order = DB::transaction(function () use ($validated) {
            $car = Car::lockForUpdate()->findOrFail($validated['car_id']);

            if ($car->status !== 'available') {
                return null;
            }

            $totalDays = (int) Carbon::parse($validated['start_date'])->diffInDays($validated['end_date']);

            $order = Order::create([
                'car_id' => $car->id,
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'total_days' => $totalDays,
                'total_price' => $totalDays * $car->price_per_day,
                'status' => 'pending',
            ]);

            $car->update(['status' => 'reserved']);

            return $order;
        });

        if ($order === null) {
            return back()
                ->withInput()
                ->withErrors(['car_id' => 'This car is not available for booking right now.']);
        }

        $request->session()->push(self::SESSION_KEY, $order->id);

        return redirect()
            ->route('orders.index')
            ->with('success', "Your reservation for the {$order->car->name} has been submitted.");
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        abort_unless(in_array($order->id, $this->visitorOrderIds($request), true), 404);

        if (! in_array($order->status, ['pending', 'confirmed'], true)) {
            return redirect()
                ->route('orders.index')
                ->withErrors(['order' => 'Only pending or confirmed orders can be cancelled.']);
        }

        $order->update(['status' => 'cancelled']);

        if ($order->car->status === 'reserved') {
            $order->car->update(['status' => 'available']);
        }

        return redirect()
            ->route('orders.index')
            ->with('success', 'Your order has been cancelled.');
    }

    /**
     * @return list<int>
     */
    private function visitorOrderIds(Request $request): array
    {
        return array_values(array_map('intval', (array) $request->session()->get(self::SESSION_KEY, [])));
    }
}

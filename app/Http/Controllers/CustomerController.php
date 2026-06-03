<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::paginate(15);
        return view('customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Customer::create($request->all());
        return back()->with('success', 'Cliente cadastrado.');
    }

    public function update(Request $request, Customer $customer)
    {
        $customer->update($request->all());
        return back()->with('success', 'Cliente atualizado.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return back()->with('success', 'Cliente removido.');
    }
}

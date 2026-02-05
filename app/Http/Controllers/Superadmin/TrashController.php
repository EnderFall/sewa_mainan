<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Toy;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class TrashController extends Controller
{
    public function index()
    {
        $trashedToys = Toy::onlyTrashed()->count();
        $trashedCategories = Category::onlyTrashed()->count();
        $trashedOrders = Order::onlyTrashed()->count();
        $trashedUsers = User::onlyTrashed()->count();

        $totalTrashed = $trashedToys + $trashedCategories + $trashedOrders + $trashedUsers;

        return view('superadmin.trash.index', compact(
            'trashedToys',
            'trashedCategories',
            'trashedOrders',
            'trashedUsers',
            'totalTrashed'
        ));
    }

    public function toys()
    {
        $toys = Toy::onlyTrashed()->paginate(15);
        return view('superadmin.trash.toys', compact('toys'));
    }

    public function categories()
    {
        $categories = Category::onlyTrashed()->paginate(15);
        return view('superadmin.trash.categories', compact('categories'));
    }

    public function orders()
    {
        $orders = Order::onlyTrashed()->paginate(15);
        return view('superadmin.trash.orders', compact('orders'));
    }

    public function users()
    {
        $users = User::onlyTrashed()->paginate(15);
        return view('superadmin.trash.users', compact('users'));
    }

    public function restoreToy($id)
    {
        Toy::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->back()->with('success', 'Toy restored successfully');
    }

    public function restoreCategory($id)
    {
        Category::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->back()->with('success', 'Category restored successfully');
    }

    public function restoreOrder($id)
    {
        Order::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->back()->with('success', 'Order restored successfully');
    }

    public function restoreUser($id)
    {
        User::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->back()->with('success', 'User restored successfully');
    }

    public function forceDeleteToy($id)
    {
        Toy::onlyTrashed()->findOrFail($id)->forceDelete();
        return redirect()->back()->with('success', 'Toy permanently deleted');
    }

    public function forceDeleteCategory($id)
    {
        Category::onlyTrashed()->findOrFail($id)->forceDelete();
        return redirect()->back()->with('success', 'Category permanently deleted');
    }

    public function forceDeleteOrder($id)
    {
        Order::onlyTrashed()->findOrFail($id)->forceDelete();
        return redirect()->back()->with('success', 'Order permanently deleted');
    }

    public function forceDeleteUser($id)
    {
        User::onlyTrashed()->findOrFail($id)->forceDelete();
        return redirect()->back()->with('success', 'User permanently deleted');
    }

    public function emptyTrash()
    {
        Toy::onlyTrashed()->forceDelete();
        Category::onlyTrashed()->forceDelete();
        Order::onlyTrashed()->forceDelete();
        User::onlyTrashed()->forceDelete();

        return redirect()->back()->with('success', 'Trash emptied successfully');
    }
}

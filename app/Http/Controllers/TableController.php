<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::orderBy('table_number')->get();

        return view('tables.index', compact('tables'));
    }

    public function dirty(Table $table)
    {
        $table->update([
            'status' => 'perlu_dibersihkan',
        ]);

        return redirect()
            ->route('tables.index')
            ->with('success', 'Meja ' . $table->table_number . ' perlu dibersihkan.');
    }

    public function clean(Table $table)
    {
        $table->update([
            'status' => 'tersedia',
        ]);

        return redirect()
            ->route('tables.index')
            ->with('success', 'Meja ' . $table->table_number . ' sudah dibersihkan dan siap digunakan.');
    }
}
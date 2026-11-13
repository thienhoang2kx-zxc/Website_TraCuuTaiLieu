<?php

namespace App\Http\Controllers;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    // 1. Hiển thị danh sách phiếu hỗ trợ
    public function index()
    {
        $tickets = SupportTicket::orderBy('id', 'desc')->get();

        return view('tickets.index', compact('tickets'));
    }

    // 2. Hiển thị form thêm phiếu hỗ trợ
    public function create()
    {
        return view('tickets.create');
    }

    // 3. Lưu phiếu hỗ trợ mới vào database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:150',
            'description' => 'required',
            'category' => 'required',
            'priority' => 'required',
            'requester_name' => 'required|max:100',
        ]);

        SupportTicket::create([
            'ticket_code' => 'TCK-' . strtoupper(uniqid()),
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'priority' => $request->priority,
            'status' => 'New',
            'requester_name' => $request->requester_name,
        ]);

        return redirect()->route('tickets.index')
            ->with('success', 'Thêm phiếu hỗ trợ thành công!');
    }

    // 4. Hiển thị chi tiết một phiếu hỗ trợ
    public function show(string $id)
    {
        $ticket = SupportTicket::findOrFail($id);

        return view('tickets.show', compact('ticket'));
    }

    // 5. Hiển thị form chỉnh sửa phiếu hỗ trợ
    public function edit(string $id)
    {
        $ticket = SupportTicket::findOrFail($id);

        return view('tickets.edit', compact('ticket'));
    }

    // 6. Cập nhật phiếu hỗ trợ
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|max:150',
            'description' => 'required',
            'category' => 'required',
            'priority' => 'required',
            'status' => 'required',
            'requester_name' => 'required|max:100',
        ]);

        $ticket = SupportTicket::findOrFail($id);

        $ticket->update($request->only([
            'title',
            'description',
            'category',
            'priority',
            'status',
            'requester_name',
        ]));

        return redirect()->route('tickets.index')
            ->with('success', 'Cập nhật phiếu hỗ trợ thành công!');
    }

    // 7. Xóa phiếu hỗ trợ
    public function destroy(string $id)
    {
        $ticket = SupportTicket::findOrFail($id);

        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Xóa phiếu hỗ trợ thành công!');
    }
}


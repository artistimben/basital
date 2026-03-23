<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductQuestion;
use Illuminate\Http\Request;

class ProductQuestionAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductQuestion::with(['product', 'user'])->latest();

        if ($request->filled('status')) {
            if ($request->input('status') === 'approved') {
                $query->where('status', 'approved');
            } elseif ($request->input('status') === 'pending') {
                $query->where('status', 'pending');
            } elseif ($request->input('status') === 'rejected') {
                $query->where('status', 'rejected');
            }
        }

        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $query->where(function ($inner) use ($q) {
                $inner->where('question', 'like', '%' . $q . '%')
                    ->orWhere('answer', 'like', '%' . $q . '%')
                    ->orWhere('name', 'like', '%' . $q . '%')
                    ->orWhere('email', 'like', '%' . $q . '%');
            });
        }

        $questions = $query->paginate(25)->appends($request->query());

        return view('admin.product-questions.index', compact('questions'));
    }

    public function update(Request $request, ProductQuestion $question)
    {
        $request->validate([
            'action' => 'required|in:save,approve,reject',
            'question' => 'required|string|min:8|max:2000',
            'answer' => 'nullable|string|max:2000',
            'rejected_reason' => 'nullable|string|max:1000',
        ]);

        $action = (string) $request->input('action');
        $textQuestion = trim((string) $request->input('question'));
        $answer = trim((string) $request->input('answer', ''));
        $rejectedReason = trim((string) $request->input('rejected_reason', ''));

        $status = $question->status ?: 'pending';
        if ($action === 'approve') {
            $status = 'approved';
        } elseif ($action === 'reject') {
            $status = 'rejected';
        }

        $question->update([
            'question' => $textQuestion,
            'status' => $status,
            'is_approved' => $status === 'approved',
            'approved_at' => $status === 'approved' ? now() : null,
            'answer' => $answer !== '' ? $answer : null,
            'answered_at' => $answer !== '' ? now() : null,
            'rejected_reason' => $status === 'rejected' ? ($rejectedReason !== '' ? $rejectedReason : 'Admin tarafından reddedildi') : null,
        ]);

        return back()->with('success', 'Soru-cevap güncellendi.');
    }

    public function destroy(ProductQuestion $question)
    {
        $question->delete();
        return back()->with('success', 'Soru silindi.');
    }
}


<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\Student;
use App\Models\Class_;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class FeeController extends Controller
{
    /**
     * Display a listing of fees.
     */
    public function index(): View
    {
        $fees = Fee::with('student.user', 'feeStructure')->paginate(20);
        return view('fees.index', compact('fees'));
    }

    /**
     * Show fee structure setup
     */
    public function structures(): View
    {
        $structures = FeeStructure::with('class')->paginate(20);
        return view('fees.structures.index', compact('structures'));
    }

    /**
     * Show form to create fee structure
     */
    public function createStructure(): View
    {
        $classes = Class_::all();
        return view('fees.structures.create', compact('classes'));
    }

    /**
     * Store fee structure
     */
    public function storeStructure(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'name' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'frequency' => 'required|in:monthly,quarterly,annual',
            'description' => 'nullable|string',
        ]);

        FeeStructure::create($validated);
        return redirect()->route('fees.structures')->with('success', 'Fee structure created successfully!');
    }

    /**
     * Collect fee payment
     */
    public function collect(Request $request): View
    {
        $classes = Class_::all();
        $students = [];

        if ($request->class_id) {
            $students = Student::where('class_id', $request->class_id)
                ->with('user', 'fees')
                ->get();
        }

        return view('fees.collect', compact('classes', 'students'));
    }

    /**
     * Store fee payment
     */
    public function storePayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'fee_id' => 'required|exists:fees,id',
            'amount_paid' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,cheque,bank_transfer,online',
            'payment_date' => 'required|date',
            'remarks' => 'nullable|string',
        ]);

        $fee = Fee::find($validated['fee_id']);

        // Check if payment amount is valid
        $totalPaid = $fee->payments()->sum('amount_paid');
        if (($totalPaid + $validated['amount_paid']) > $fee->amount) {
            return back()->with('error', 'Payment amount exceeds remaining balance!');
        }

        $receiptNumber = 'RCP-' . now()->format('Y') . '-' . str_pad(FeePayment::count() + 1, 6, '0', STR_PAD_LEFT);

        FeePayment::create([
            'fee_id' => $fee->id,
            'receipt_number' => $receiptNumber,
            'amount_paid' => $validated['amount_paid'],
            'payment_date' => $validated['payment_date'],
            'payment_method' => $validated['payment_method'],
            'remarks' => $validated['remarks'],
            'received_by' => auth()->id(),
        ]);

        // Update fee status if fully paid
        if (($totalPaid + $validated['amount_paid']) >= $fee->amount) {
            $fee->update(['is_paid' => true]);
        }

        return redirect()->route('fees.index')->with('success', 'Payment recorded successfully!');
    }

    /**
     * Show fee report
     */
    public function report(): View
    {
        $totalFees = Fee::sum('amount');
        $totalCollected = FeePayment::sum('amount_paid');
        $pendingFees = $totalFees - $totalCollected;

        $feesByStatus = Fee::selectRaw('is_paid, count(*) as count, sum(amount) as total_amount')
            ->groupBy('is_paid')
            ->get();

        return view('fees.report', compact('totalFees', 'totalCollected', 'pendingFees', 'feesByStatus'));
    }
}

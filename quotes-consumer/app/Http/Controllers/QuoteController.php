<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\QuoteService;

class QuoteController extends Controller
{
    protected $quoteService;

    public function __construct(QuoteService $quoteService)
    {
        $this->quoteService = $quoteService;
    }

    public function index()
    {
        $response = $this->quoteService->getAllQuotes();
        $quotes = $response['success'] ? $response['data'] : [];

        return view('quotes.index', compact('quotes'));
    }

    public function show($id)
    {
        $response = $this->quoteService->getQuoteById($id);
        $quote = $response['success'] ? $response['data'] : null;

        return view('quotes.show', compact('quote'));
    }

    public function create()
    {
        return view('quotes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'author' => 'required|string|max:255',
            'text' => 'required|string',
            'category' => 'nullable|string|max:100'
        ]);

        $response = $this->quoteService->createQuote($request->only(['author', 'text', 'category']));

        if ($response['success']) {
            return redirect()->route('quotes.index')->with('success', 'Quote created successfully!');
        }

        return back()->with('error', $response['message']);
    }

    public function edit($id)
    {
        $response = $this->quoteService->getQuoteById($id);
        $quote = $response['success'] ? $response['data'] : null;

        if (!$quote) {
            return redirect()->route('quotes.index')->with('error', 'Quote not found');
        }

        return view('quotes.edit', compact('quote'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'author' => 'required|string|max:255',
            'text' => 'required|string',
            'category' => 'nullable|string|max:100'
        ]);

        $response = $this->quoteService->updateQuote($id, $request->only(['author', 'text', 'category']));

        if ($response['success']) {
            return redirect()->route('quotes.index')->with('success', 'Quote updated successfully!');
        }

        return back()->with('error', $response['message']);
    }

    public function destroy($id)
    {
        $response = $this->quoteService->deleteQuote($id);

        if ($response['success']) {
            return redirect()->route('quotes.index')->with('success', 'Quote deleted successfully!');
        }

        return back()->with('error', $response['message']);
    }
}

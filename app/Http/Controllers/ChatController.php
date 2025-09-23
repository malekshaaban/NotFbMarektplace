<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Product;

class ChatController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $userMessage = $request->input('message');

        // Fetch all product details
        $products = Product::select(
            'id', 'user_id', 'name', 'description', 'price', 'category', 
            'in_stock', 'tags', 'rating', 'is_digital', 'image', 'additional_images'
        )->get()->toArray();

        // Group products by category
        $productsByCategory = [];
        foreach ($products as $product) {
            $productsByCategory[$product['category']][] = $product;
        }

        // Build system prompt with conditional behavior
        $systemPrompt = "You are a friendly and helpful store assistant. 
You know all products in the store. 
- If the user asks a general question about a category, list only the product names. 
- If the user asks for details about a specific product (price, description, seller, etc.), provide full info. 
- Never invent products. Only talk about real products.\n\n";

        // Include all product info for the AI to reference if needed
        foreach ($productsByCategory as $category => $items) {
            $systemPrompt .= "- {$category}:\n";
            foreach ($items as $p) {
                $systemPrompt .= "  * {$p['name']}: {$p['description']}. "
                               . "Price: \${$p['price']}. "
                               . "Rating: {$p['rating']}. "
                               . ($p['in_stock'] ? "In stock. " : "Out of stock. ")
                               . ($p['is_digital'] ? "Digital product. " : "")
                               . (!empty($p['tags']) ? "Tags: {$p['tags']}. " : "")
                               . "Published by user ID: {$p['user_id']}.\n";
            }
        }

        // Retrieve conversation from session
        $conversation = session('chat_history', []);
        $conversation[] = ['role' => 'user', 'content' => $userMessage];

        // Send to Azure OpenAI
        $response = Http::withHeaders([
            'api-key' => env('AZURE_OPENAI_KEY'),
            'Content-Type' => 'application/json',
        ])->post(env('AZURE_OPENAI_ENDPOINT') . '/openai/deployments/' . env('AZURE_OPENAI_DEPLOYMENT') . '/chat/completions?api-version=' . env('AZURE_OPENAI_API_VERSION'), [
            'messages' => array_merge(
                [['role' => 'system', 'content' => $systemPrompt]],
                $conversation
            ),
            'max_tokens' => 700,
        ]);

        $data = $response->json();
        $reply = $data['choices'][0]['message']['content'] ?? $data['error']['message'] ?? 'Sorry, no response from AI.';

        // Save conversation in session
        $conversation[] = ['role' => 'assistant', 'content' => $reply];
        session(['chat_history' => $conversation]);

        return response()->json(['reply' => $reply]);
    }

    public function resetConversation()
    {
        session()->forget('chat_history');
        return response()->json(['status' => 'conversation reset']);
    }
}

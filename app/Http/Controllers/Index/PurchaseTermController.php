<?php

namespace App\Http\Controllers\Index;

use App\Http\Controllers\Controller;
use App\Models\BankOffer;
use App\Models\PurchaseTerm;
use App\Services\PageComponents;

class PurchaseTermController extends Controller
{
    public function index(PageComponents $pageComponents)
    {
        $purchaseTerms = PurchaseTerm::query()->active()->oldest('order')->get();

        $textComponent = $pageComponents->getComponents(PageComponents::SLUG_PURCHASE_TERMS_TEXT);

        return $this->view('index2024.purchase-terms.index', compact('textComponent', 'purchaseTerms'), [], true);
    }

    public function show($slug)
    {
        $article = PurchaseTerm::query()->where([['slug', $slug],['is_disabled',0]])->firstOrFail();
        
        return $this->view('index2024.purchase-terms.show', compact('article'));
    }
}

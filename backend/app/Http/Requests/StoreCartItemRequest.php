<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Validation\Validator;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCartItemRequest extends FormRequest
{
  /**
   * Get the validation rules that apply to the request.
   *
   * @return array<string, ValidationRule|array<mixed>|string>
   */
  public function rules(): array
  {
    return [
      'product_id' => ['required', 'integer', 'exsists:products,id'],
      'color' => ['required', 'string', 'max:50'],
      'quantity' => ['required', 'integer', 'min:1', 'max:99']
    ];
  }

  public function after(): array
  {
    return [
      function (Validator $validator): void {
        if ($validator->errors()->isNotEmpty()) {
          return;
        }

        $product = Product::find($this->integer('product_id'));
        $names = collect($product?->colors)->pluck('name');

        if (!$names->contains($this->string('color')->toString())) {
          $validator->errors()->add('color', 'The selected color is not available for this product.');
        }
      }
    ];
  }
}

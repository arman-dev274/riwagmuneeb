<?php

namespace App\Filament\Admin\Resources\Products\Pages;

use App\Filament\Admin\Resources\Products\ProductResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\ProductVariant;
use App\Models\product_image;

class CreateProduct extends CreateRecord
{
    protected function afterCreate(): void
{
    $data = $this->form->getState();
    $product = $this->record;

    // ✅ Variants
    if (!empty($data['variants'])) {
        foreach ($data['variants'] as $variant) {
            ProductVariant::create([
                'product_id' => $product->id,
                'size'       => $variant['size'],
                'color'      => $variant['color'] ?? null,
                'stock'      => $variant['stock'],
                'discount_price'=> $variant['discount_price'],
            ]);
        }
    }

    // ✅ Images
    if (!empty($data['images'])) {
        foreach ($data['images'] as $image) {
            product_image::create([
                'product_id' => $product->id,
                'img_path'   => $image,
            ]);
        }
    }
}
    protected static string $resource = ProductResource::class;
}

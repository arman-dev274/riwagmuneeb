<?php

namespace App\Filament\Admin\Resources\Products\Pages;

use App\Filament\Admin\Resources\Products\ProductResource;
use Filament\Resources\Pages\EditRecord;
use App\Models\ProductVariant;
use App\Models\product_image;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['images'] = $this->record->images->pluck('img_path')->toArray();

        return $data;
    }
    protected function afterSave(): void
    {
        $data = $this->form->getState();
        $product = $this->record;

        // =========================
        // ✅ Variants (UPDATE + CREATE + DELETE)
        // =========================
        $keepIds = [];

        if (!empty($data['variants'])) {
            foreach ($data['variants'] as $variant) {

                if (!empty($variant['id'])) {
                    // ✅ Update existing
                    $productVariant = ProductVariant::find($variant['id']);
                } else {
                    // ✅ Create new
                    $productVariant = new ProductVariant();
                    $productVariant->product_id = $product->id;
                }

                $productVariant->size  = $variant['size'];
                $productVariant->color = $variant['color'] ?? null;
                $productVariant->stock = $variant['stock'];
                $productVariant->discount_price = $variant['discount_price'];
                $productVariant->save();

                $keepIds[] = $productVariant->id;
            }
        }

        // ✅ Delete removed variants
        ProductVariant::where('product_id', $product->id)
            ->whereNotIn('id', $keepIds)
            ->delete();


        // =========================
        // ✅ DELETE Images (manual checkbox logic)
        // =========================
        if (!empty($data['delete_images'])) {
            foreach ($data['delete_images'] as $imgId) {
                $image = product_image::find($imgId);
                if ($image) {
                    $image->delete();
                }
            }
        }

        // =========================
        // ✅ ADD New Images
        // =========================
        if (!empty($data['images'])) {
            foreach ($data['images'] as $image) {
                product_image::create([
                    'product_id' => $product->id,
                    'img_path'   => $image,
                ]);
            }
        }
    }
}
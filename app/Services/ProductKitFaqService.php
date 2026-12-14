<?php

namespace App\Services;

use App\Models\ProductKit;
use App\Models\ProductKitFaq;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProductKitFaqService
{
    /**
     * Get paginated FAQs with search & filters.
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginatedFaqs(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = ProductKitFaq::query()->with('productKit');

        // Search in question, answer, or kit name
        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('prodKit_faqs_ques', 'like', "%{$search}%")
                  ->orWhere('prodKit_faqs_answer', 'like', "%{$search}%")
                  ->orWhereHas('productKit', function ($sub) use ($search) {
                      $sub->where('productKit_Name', 'like', "%{$search}%")
                          ->orWhere('productKit_Sku', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by Product Kit ID
        if (!empty($filters['product_id']) && $filters['product_id'] !== 'all') {
            $query->where('prodKit_faq_productKit_id', (int) $filters['product_id']);
        }

        // Filter by Status (0 = Active, 1 = Inactive)
        if (isset($filters['status']) && $filters['status'] !== '' && $filters['status'] !== 'all') {
            $query->where('prodKit_faqs_status', (int) $filters['status']);
        }

        return $query->orderBy('prodKit_faqs_id', 'desc')->paginate($perPage);
    }

    /**
     * Get aggregate KPI metrics for Product Kit FAQs.
     *
     * @return array
     */
    public function getFaqStats(): array
    {
        return [
            'total'    => ProductKitFaq::count(),
            'active'   => ProductKitFaq::where('prodKit_faqs_status', ProductKitFaq::STATUS_ACTIVE)->count(),
            'inactive' => ProductKitFaq::where('prodKit_faqs_status', ProductKitFaq::STATUS_INACTIVE)->count(),
        ];
    }

    /**
     * Get product kits list for dropdowns.
     *
     * @return Collection
     */
    public function getProductKitsList(): Collection
    {
        return ProductKit::select('productKit_id', 'productKit_Name', 'productKit_Sku')
            ->orderBy('productKit_Name', 'asc')
            ->get();
    }

    /**
     * Find a single FAQ by ID.
     *
     * @param int $id
     * @return ProductKitFaq
     */
    public function findFaq(int $id): ProductKitFaq
    {
        return ProductKitFaq::with('productKit')->findOrFail($id);
    }

    /**
     * Store new FAQ(s). Supports both single Q&A and multiple Q&A arrays.
     *
     * @param array $data
     * @return array Array of created ProductKitFaq models
     */
    public function storeFaqs(array $data): array
    {
        $productId = (int) $data['prodKit_faq_productKit_id'];
        $status    = isset($data['prodKit_faqs_status']) ? (int) $data['prodKit_faqs_status'] : ProductKitFaq::STATUS_ACTIVE;
        $title     = $data['prodKit_faqs_title'] ?? '';

        $created = [];

        // Check if array of questions or single question
        if (isset($data['prodKit_faqs_ques']) && is_array($data['prodKit_faqs_ques'])) {
            $questions = $data['prodKit_faqs_ques'];
            $answers   = $data['prodKit_faqs_answer'] ?? [];

            foreach ($questions as $idx => $ques) {
                $q = trim($ques ?? '');
                $a = trim($answers[$idx] ?? '');

                if ($q !== '') {
                    $created[] = ProductKitFaq::create([
                        'prodKit_faq_productKit_id' => $productId,
                        'prodKit_faqs_title'        => $title,
                        'prodKit_faqs_ques'         => $q,
                        'prodKit_faqs_answer'       => $a,
                        'prodKit_faqs_status'       => $status,
                        'prodKit_faqs_createdAt'    => time(),
                    ]);
                }
            }
        } elseif (!empty($data['prodKit_faqs_ques'])) {
            $created[] = ProductKitFaq::create([
                'prodKit_faq_productKit_id' => $productId,
                'prodKit_faqs_title'        => $title,
                'prodKit_faqs_ques'         => trim($data['prodKit_faqs_ques']),
                'prodKit_faqs_answer'       => trim($data['prodKit_faqs_answer'] ?? ''),
                'prodKit_faqs_status'       => $status,
                'prodKit_faqs_createdAt'    => time(),
            ]);
        }

        return $created;
    }

    /**
     * Update an existing FAQ.
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateFaq(int $id, array $data): bool
    {
        $faq = $this->findFaq($id);

        $updateData = [
            'prodKit_faq_productKit_id' => (int) $data['prodKit_faq_productKit_id'],
            'prodKit_faqs_title'        => $data['prodKit_faqs_title'] ?? ($faq->prodKit_faqs_title ?? ''),
            'prodKit_faqs_ques'         => trim($data['prodKit_faqs_ques']),
            'prodKit_faqs_answer'       => trim($data['prodKit_faqs_answer'] ?? ''),
        ];

        if (isset($data['prodKit_faqs_status'])) {
            $updateData['prodKit_faqs_status'] = (int) $data['prodKit_faqs_status'];
        }

        return (bool) $faq->update($updateData);
    }

    /**
     * Update FAQ active/inactive status.
     *
     * @param int $id
     * @param int $status
     * @return bool
     */
    public function updateStatus(int $id, int $status): bool
    {
        $faq = $this->findFaq($id);
        return (bool) $faq->update(['prodKit_faqs_status' => $status]);
    }

    /**
     * Delete an FAQ.
     *
     * @param int $id
     * @return bool
     */
    public function deleteFaq(int $id): bool
    {
        $faq = $this->findFaq($id);
        return (bool) $faq->delete();
    }
}



<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\CreateOrderAction;
use App\Actions\UpdateOrderStatusAction;
use App\Http\Requests\Api\V1\OrderRequest;
use App\Http\Requests\Api\V1\UpdateOrderStatusRequest;
use App\Http\Resources\Api\V1\OrderResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $user = auth()->user();
        $orders = Order::with(['customer', 'items.product', 'items.variant']);

        if ($user->isCustomer()) {
            $orders->where('customer_id', $user->id);
        } elseif ($user->isVendor()) {
            $orders->whereHas('items.product', function ($query) use ($user) {
                $query->where('vendor_id', $user->id);
            });
        }

        $orders = $orders->when($request->has('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->has('date_from'), function ($query) use ($request) {
                $query->where('created_at', '>=', $request->date_from);
            })
            ->when($request->has('date_to'), function ($query) use ($request) {
                $query->where('created_at', '<=', $request->date_to);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 15);

        return $this->paginated(OrderResource::collection($orders));
    }

    public function store(OrderRequest $request, CreateOrderAction $action): JsonResponse
    {
        $data = $request->validated();
        $data['customer_id'] = auth()->id();
        $data['customer_email'] = auth()->user()->email;
        $data['customer_phone'] = auth()->user()->phone;

        $order = $action->execute($data);
        return $this->created(new OrderResource($order));
    }

    public function show(Order $order): JsonResponse
    {
        // Authorization check
        $user = auth()->user();
        if ($user->isCustomer() && $order->customer_id !== $user->id) {
            return $this->error('Unauthorized', 403);
        }
        if ($user->isVendor() && !$order->items->where('product.vendor_id', $user->id)->count()) {
            return $this->error('Unauthorized', 403);
        }

        return $this->success(new OrderResource($order->load(['customer', 'items.product', 'items.variant'])));
    }

    public function updateStatus(
        UpdateOrderStatusRequest $request, 
        Order $order, 
        UpdateOrderStatusAction $action
    ): JsonResponse {
        $updatedOrder = $action->execute($order->id, $request->status, $request->reason);
        return $this->success(new OrderResource($updatedOrder));
    }

    public function cancel(Order $order, UpdateOrderStatusAction $action): JsonResponse
    {
        if (!$order->canBeCancelled()) {
            return $this->error('Order cannot be cancelled in its current status', 422);
        }

        $updatedOrder = $action->execute($order->id, 'cancelled', 'Cancelled by user');
        return $this->success(new OrderResource($updatedOrder));
    }
}
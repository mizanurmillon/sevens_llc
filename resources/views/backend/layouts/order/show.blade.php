@extends('backend.app')
@push('style')
    <style>
        .order-track {
            margin-top: 2rem;
            padding: 0 1rem;
            border-top: 1px dashed #2c3e50;
            padding-top: 2.5rem;
            display: flex;
            flex-direction: column;
        }

        .order-track-step {
            display: flex;
            height: 6rem;
        }

        .order-track-step:last-child {
            overflow: hidden;
            height: 4rem;
        }

        .order-track-step:last-child .order-track-status span:last-of-type {
            display: none;
        }

        .order-track-status {
            margin-right: 1.5rem;
            position: relative;
        }

        .order-track-status-dot {
            display: block;
            width: 2.2rem;
            height: 2.2rem;
            border-radius: 50%;
            background: #fb7185;
        }

        .order-track-status-line {
            display: block;
            margin: 0 auto;
            width: 2px;
            height: 6rem;
            background: #fb7185;
        }

        .order-track-text-stat {
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: 3px;
        }

        .order-track-text-sub {
            font-size: .875rem;
            font-weight: 300;
        }

        .order-track {
            transition: all 0.3s height 0.3s;
            transform-origin: top center;
        }
    </style>
@endpush

@section('title', 'Order Page')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8 col-md-4 order-0">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3" style="color: rgb(11 123 247) !important">Order Product information
                            <span class="float-end">
                                @if($order->status == 'pending')
                                    <span class="badge bg-info text-white">Pending</span>
                                @elseif($order->status == 'confirmed')
                                    <span class="badge bg-primary text-white">Confirmed</span>
                                @elseif($order->status == 'processing')
                                    <span class="badge bg-warning text-white">Processing</span>
                                @elseif($order->status == 'shipped')
                                    <span class="badge bg-info text-white">Shipped</span>
                                @elseif($order->status == 'delivered')
                                    <span class="badge bg-success text-white">Delivered</span>
                                @elseif($order->status == 'canceled')
                                    <span class="badge bg-danger text-white">Canceled</span>
                                @endif
                            </span>
                        </h4>
                            <p class="p-0 m-0">Product Category: <span class="text-muted">{{ $order->category?->name ?? 'N/A' }}</span> </p>
                            <p class="p-0 m-0">Item Type: <span class="text-muted">{{  $order->item_type ?? 'N/A'}} </span></p>
                            <p class="p-0 m-0">Material: <span class="text-muted">{{  $order->material ?? 'N/A'}} </span></p>
                            <p class="p-0 m-0">Accessories: <span class="text-muted">{{  $order->accessories ?? 'N/A'}} </span></p>
                            <p class="p-0 m-0">Size: <span class="text-muted">{{  $order->size ?? 'N/A'}} </span></p>
                            <p class="p-0 m-0">Thickness in micron: <span class="text-muted">{{  $order->thickness_in_micron ?? 'N/A'}} </span></p>
                            <p class="p-0 m-0">Quantity: <span class="text-muted">{{  $order->quantity ?? 'N/A'}} </span></p>
                            <p class="p-0 m-0">Label: <span class="text-muted">@if($order->label == 1) Yes @else No @endif</span></p>
                            <p class="p-0 m-0">Reoccurring: <span class="text-muted"> @if($order->reoccurring == 1) Yes @else No @endif</span></p>
                    </div>
                </div>
                <br>
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-3" style="color: rgb(11 123 247) !important">Design information</h4>
                            <p class="p-0 m-0">Design Options: <span class="text-muted">{{ $order->design_options ?? 'N/A' }}</span> </p>
                            <p class="p-0 m-0">Design Details: <span class="text-muted">{{  $order->design_details ?? 'N/A'}} </span></p>
                            <p class="p-0 m-0">color: <span class="text-muted"> <div style="background-color:{{  $order->color_code ?? 'N/A'}};  width: 100px; height: 20px; border-radius: 5px; color: #fff; text-align: center;">{{  $order->color_code ?? 'N/A'}}</div> </span></p>
                            <p class="p-0 m-0">Preferred Finish: <span class="text-muted">{{  $order->preferred_finish ?? 'N/A'}} </span></p>
                            <p class="p-0 m-0">Brand Text: <span class="text-muted">{{  $order->brand_text ?? 'N/A'}} </span></p>
                            <p class="p-0 m-0">Design Placement: <span class="text-muted">{{  $order->design_placement ?? 'N/A'}} </span></p>
                            <p class="p-0 m-0">Logo Included: <span class="text-muted">@if($order->logo_included == 1) Yes @else No @endif</span><span>
                               @if($order->logo_included == 1) 
                                <a href="{{ asset($order->logo) }}" target="_blank" download><img src="{{ asset($order->logo ?? 'backend/images/placeholder/image_placeholder.png') }}" alt="" style="width: 50; height: 50;"></a>
                               @endif

                            </span></p><br>

                            <p class="p-0 m-0">Design Image: <span class="text-muted">
                              <img src="{{ asset($order->image ?? 'backend/images/placeholder/image_placeholder.png') }}" alt="" style="width: 50; height: 50;">
                            </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-8 order-0">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title" style="color: rgb(11 123 247) !important">Customer Information
                            <a href="{{ route('orders.index') }}" class="btn btn-danger float-end">Back</a>
                        </h4>
                        <div class="items-center mb-4">
                            <img src="{{ asset( $order->user?->avatar ?? 'backend/images/placeholder/image_placeholder.png') }}"
                                alt="Customer Image" class="rounded mb-2" style="width: 3rem; height: 3rem;">
                            <div>
                                <p class="p-0 m-0 font-bold"
                                    style="font-size: 1.2rem; font-weight: bold; color: rgb(11 123 247) !important">
                                    {{ $order->user?->first_name ?? 'N/A' }} {{ $order->user?->last_name ?? '' }}
                                    </p>
                                <p class="p-0 m-0">Email: <span class="text-muted">{{ $order->user?->email ?? 'N/A' }}</span> </p>
                                <p class="p-0 m-0">Phone: <span class="text-muted">{{  $order->user?->phone ?? 'N/A'}} </span></p>
                                <p class="p-0 m-0">Country: <span class="text-muted">{{  $order->user?->country ?? 'N/A'}} </span></p>
                                <p class="p-0 m-0">State: <span class="text-muted">{{  $order->user?->state ?? 'N/A'}} </span></p>
                                <p class="p-0 m-0">Zipcode: <span class="text-muted">{{  $order->user?->zipcode ?? 'N/A'}} </span></p>
                                <p class="p-0 m-0">Address: <span class="text-muted">{{  $order->user?->address ?? 'N/A'}} </span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title" style="color: rgb(11 123 247) !important">Shipping Information</h4>
                        <div class="items-center mb-4">
                            <div>
                                <p class="p-0 m-0 font-bold" style="font-size: 1.2rem; font-weight: bold; color: rgb(11 123 247) !important">{{ $order->company_name }}</p>
                                <p class="p-0 m-0">Full Name: <span class="text-muted">{{$order->full_name}}</span> </p>
                                <p class="p-0 m-0">Phone: <span class="text-muted">{{$order->phone}} </span> </p>
                                <p class="p-0 m-0">Email: <span class="text-muted">{{$order->email}}</span></p>
                                <p class="p-0 m-0">Address: <span class="text-muted">{{$order->address}}</span></p>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
@endsection

@push('script')
    
@endpush
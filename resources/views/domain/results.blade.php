<x-userlayout>
    <div class="page-body">
        <div class="container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-sm-6 col-12">
                        <h2>Domain Result</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header card-no-border pb-0">
                            <h3>Domain Cart</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="order-history table-responsive wishlist">
                                   @if($isAvailable)
                                  
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Domain Name</th>
                                                <th>Price</th>
                                                <th>Duration</th>
                                                <th></th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="product-name">
                                                        <a href="#">{{ $domain }}</a>
                                                    </div>
                                                </td>
                                                <td>₹ {{ number_format($price, 2) }}</td>
                                               <td>
                                                <fieldset class="duration-box">
                                                    <div class="input-group">
                                                        <span class="form-control-plaintext">{{ $duration }} {{ $duration > 1 ? 'Years' : 'Year' }}</span>
                                                    </div>
                                                </fieldset>
                                            </td>

                                                <td>
                                                    <i class="text-muted" data-feather="x-circle"></i>
                                                </td>
                                                <td><span id="total-price">₹ {{ number_format($price*$duration, 2) }}</span></td>
                                            </tr>

                                            <!-- Discount Applied Row -->
                                            @if($discountApplied > 0)
                                            <tr>
                                                <td colspan="3">
                                                    <strong>Discount Applied:</strong>
                                                    @if($discountType == 'percentage')
                                                        {{ $offer->discount }}% off
                                                    @else
                                                        ₹ {{ number_format($offer->discount, 2) }} off
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <span>- ₹ {{ number_format($discountApplied, 2) }}</span>
                                                </td>
                                            </tr>
                                            @endif

                                            <tr>
                                                <td colspan="3">
                                                    <div class="input-group">
                                                        <input class="form-control me-2" type="text" placeholder="Enter coupon code" 
                                                            value="{{ $offer ? $offer->title : '' }}" 
                                                            readonly 
                                                            {{ $offer ? 'style=background-color:#e9ecef;' : '' }} />
                                                        

                                                        @if($offer)
                                                            <button class="btn btn-primary disabled" disabled>Applied</button>
                                                        @else
                                                            <a class="btn btn-primary" href="#">Apply</a>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="total-amount">
                                                    <h6 class="m-0 text-end"><span class="f-w-600">Total Price :</span></h6>
                                                </td>
                                                <td><span id="updated-total-price">₹ {{ number_format($discountedPrice, 2) }}</span></td>
                                            </tr>

                                            <tr>
                                                <td class="text-end" colspan="4">
                                                    <a class="btn btn-secondary cart-btn-transform" href="{{ route('domain.search') }}">Search Another</a>
                                                </td>
                                                <td>
                                                    <form action="{{ route('domain.payment') }}" method="POST">
                                                        @csrf
                                                         <input type="hidden" name="price" value="{{ $discountedPrice }}">
                                                        <input type="hidden" name="domain" value="{{ $domain }}">
                                                        <input type="hidden" name="duration" id="duration-hidden" value="{{ $duration }}">
                                                         <input type="hidden" name="discount_id" value="{{ $offer ? $offer->id : '' }}">
                                                        <input type="hidden" name="discount_amount" value="{{ $discountApplied }}">
                                                        <button type="submit" class="btn btn-success cart-btn-transform">Proceed to Payment</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                                  @else
                                                        Not Available
                                                          <td class="text-end" colspan="4">
                                                    <a class="btn btn-secondary cart-btn-transform" href="{{ route('domain.search') }}">Search Another</a>
                                                </td>
                                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       
    </div>


    <script>
        // Ensure price is passed correctly from Blade to JavaScript
        var price = parseFloat("{{ $price }}");
        var discountPerYear = parseFloat("{{ $offer ? $offer->discount : 0 }}"); // Get discount if applied

        // Update total price on duration change
        document.querySelector('select[name="duration"]').addEventListener('change', function() {
            var duration = parseInt(this.value);
            var totalPrice = price * duration;

            // Calculate the total discount
            var discountApplied = discountPerYear * duration; // ₹ discount per year * selected years
            var discountedPrice = totalPrice - discountApplied;

            // Update the displayed total price
            document.getElementById('total-price').textContent = '₹ ' + totalPrice.toFixed(2);

            // Update discounted total price
            document.getElementById('updated-total-price').textContent = '₹ ' + discountedPrice.toFixed(2);

            // Update hidden duration value
            document.getElementById('duration-hidden').value = duration;
        });
    </script>
</x-userlayout>

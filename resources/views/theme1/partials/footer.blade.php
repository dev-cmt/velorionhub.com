<!-- Footer -->
<footer>
    <div class="container ft">
        <div class="row g-4">
            <!-- Col 1: About / Brand -->
            <div class="col-12 col-md-4 ft-col">
                <h6>ABOUT US</h6>
                <p>
                    <strong>{{ $settings->company_name ?? 'Stitchman' }}</strong><br>
                    {{ $settings->address ?? 'Dhaka, Bangladesh' }}
                </p>
                @if(!empty($settings?->phone))
                    <p>
                        <strong>Phone:</strong> <a href="tel:{{ $settings->phone }}" style="color: rgba(255,255,255,.85); text-decoration:none;">{{ $settings->phone }}</a>
                    </p>
                @endif
                @if(!empty($settings?->email))
                    <p>
                        <strong>Email:</strong> <a href="mailto:{{ $settings->email }}" style="color: rgba(255,255,255,.85); text-decoration:none;">{{ $settings->email }}</a>
                    </p>
                @endif
            </div>

            <!-- Col 2: Quick Links -->
            <div class="col-12 col-md-4 ft-col">
                <h6>QUICK LINKS</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li><a href="{{ route('home') }}" style="color: rgba(255,255,255,.6); text-decoration:none;">Home</a></li>
                    <li><a href="{{ route('shop') }}" style="color: rgba(255,255,255,.6); text-decoration:none;">Shop Products</a></li>
                    <li><a href="{{ route('cart') }}" style="color: rgba(255,255,255,.6); text-decoration:none;">Shopping Cart</a></li>
                    <li><a href="{{ route('track.order') }}" style="color: rgba(255,255,255,.6); text-decoration:none;">Track Your Order</a></li>
                    <li><a href="{{ route('contacts') }}" style="color: rgba(255,255,255,.6); text-decoration:none;">Contact Us</a></li>
                    <li><a href="{{ route('privacy.policy') }}" style="color: rgba(255,255,255,.6); text-decoration:none;">Privacy Policy</a></li>
                    <li><a href="{{ route('terms.conditions') }}" style="color: rgba(255,255,255,.6); text-decoration:none;">Terms & Conditions</a></li>
                </ul>
            </div>

            <!-- Col 3: Action Buttons -->
            <div class="col-12 col-md-4 ft-col">
                <h6>CONNECT WITH US</h6>
                <div class="d-flex flex-column gap-2">
                    @if(!empty($settings?->whatsapp_number))
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->whatsapp_number) }}" target="_blank" class="btn-action btn-whatsapp">
                            <i class="fa-brands fa-whatsapp fs-5"></i> WHATSAPP
                        </a>
                    @elseif(!empty($settings?->phone))
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->phone) }}" target="_blank" class="btn-action btn-whatsapp">
                            <i class="fa-brands fa-whatsapp fs-5"></i> WHATSAPP
                        </a>
                    @endif

                    @if(!empty($settings?->facebook_page))
                        <a href="{{ $settings->facebook_page }}" target="_blank" class="btn-action btn-messenger">
                            <i class="fa-brands fa-facebook-messenger fs-5"></i> MESSENGER
                        </a>
                    @endif

                    @if(!empty($settings?->phone))
                        <a href="tel:{{ $settings->phone }}" class="btn-action btn-phone">
                            <i class="fa-solid fa-phone fs-6"></i> CALL {{ $settings->phone }}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="ft-bot mt-5">
            <div>
                &copy; {{ date('Y') }} {{ $settings->company_name ?? config('app.name', 'Laravel') }}. All rights reserved.
            </div>
            <div>
                <a href="{{ route('privacy.policy') }}">Privacy Policy</a> |
                <a href="{{ route('return.policy') }}">Return Policy</a> |
                <a href="{{ route('terms.conditions') }}">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

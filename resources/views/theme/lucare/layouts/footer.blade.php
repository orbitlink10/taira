@include('theme.lucare.layouts.store-footer')
    <!-- Vendor JS-->
    <script src="{{ url('/') }}/lucare/assets/js/vendor/modernizr-3.6.0.min.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/vendor/jquery-migrate-3.3.0.min.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/vendor/bootstrap.bundle.min.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/slick.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/jquery.syotimer.min.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/wow.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/jquery-ui.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/perfect-scrollbar.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/magnific-popup.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/select2.min.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/waypoints.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/counterup.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/jquery.countdown.min.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/images-loaded.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/isotope.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/scrollup.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/jquery.vticker-min.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/jquery.theia.sticky.js"></script>
    <script src="{{ url('/') }}/lucare/assets/js/plugins/jquery.elevatezoom.js"></script>
    <!-- Template  JS -->
    <script src="{{ url('/') }}/lucare/assets/js/main.js?v=3.4"></script>
    <script src="{{ url('/') }}/lucare/assets/js/shop.js?v=3.4"></script>






{!! get_option('chat') !!}
<script src="{{ asset('lucare/assets/js/taira.js') }}" defer></script>
@stack('scripts')




  @include('chat_widget')

  @include('partials.zivo_chat')



</body>

</html>
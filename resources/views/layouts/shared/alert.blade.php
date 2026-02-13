@if(session()->get('flash_success'))
    <script>
        $(document).ready(function () {
            new Noty({
                text: "{!! session()->get('flash_success') !!}",
                type: 'success'
            }).show();
        });
    </script>
@endif

@if(session()->get('flash_warning'))
    <script>
        $(document).ready(function () {
            new Noty({
                text: "{!! session()->get('flash_warning') !!}",
                type: 'error'
            }).show();
        });
    </script>
@endif

@if(session()->get('flash_info'))
    <script>
        $(document).ready(function () {
            new Noty({
                text: "{!! session()->get('flash_info') !!}",
                type: 'error'
            }).show();
        });
    </script>
@endif

@if(session()->get('flash_danger'))
    <script>
        $(document).ready(function () {
            new Noty({
                text: "{!! session()->get('flash_danger') !!}",
                type: 'error'
            }).show();
        });
    </script>
@endif

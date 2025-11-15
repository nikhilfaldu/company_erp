<div class="card card-primary">
    <div class="card-body">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    @if (isset($data->deployment))
                        <div class="col-sm-12 main-title-flex">
                            <h4 class="text-2xl font-semibold mb-4">🔍 System Health Check</h4>

                            <h4><b>Deployment : </b> Created at {{ date_formatter($data->deployment->created_at) }} by
                                {{ getUserFromId($data->deployment->created_by)->first_name }}
                                {{ getUserFromId($data->deployment->created_by)->last_name }}</h4>
                        </div>
                    @endif

                </div>
            </div>
        </div>
        <div>

            @php
                $healthStatus = checkSubdomainSystemHealth($data->database);
            @endphp
            <div class="mb-4">
                <p class="text-lg font-medium">🌐 Domain Name: <span
                        class="px-4 py-2 rounded-lg bg-gray-300">https://{{ $data->subdomain }}.ranndass.com</span></p>

            </div>
            <!-- Domain Status -->
            <div class="mb-4">
                <p class="text-lg font-medium">🌐 Domain Status: <span id="domainStatus"
                        class="px-4 py-2 rounded-lg bg-gray-300">Checking...</span></p>

            </div>
            <div class="mb-4">
                <p class="text-lg font-medium">🗄️ Database Name: <span
                        class="px-4 py-2 bg-red-500 rounded-lg">{{ $data->db_name }}</span>
                </p>

            </div>
            <!-- Database Status -->
            <div>
                <p class="text-lg font-medium">🗄️ Database Status: @if ($healthStatus['dbStatus'] == 'accessible')
                        <span class="px-4 py-2 bg-green-500 rounded-lg">✅ Accessible</span>
                    @else
                        <span class="px-4 py-2 bg-red-500 rounded-lg">❌ Unreachable</span>
                    @endif
                </p>

            </div>
        </div>
    </div>
</div>
@section('scripts')
    @if (isset($data->deployment))
        <script>
            function checkDomainWithImage(domain, indicatorId) {
                let img = new Image();
                img.src = domain + "/favicon.ico?" + new Date().getTime(); // Prevent caching

                img.onload = function() {
                    document.getElementById(indicatorId).innerHTML = "✅ Running";
                    document.getElementById(indicatorId).classList.add("bg-green-500");
                };

                img.onerror = function() {
                    document.getElementById(indicatorId).innerHTML = "❌ Down";
                    document.getElementById(indicatorId).classList.add("bg-red-500");
                };
            }

            document.addEventListener("DOMContentLoaded", function() {
                var domain = "https://{{ $data->subdomain }}.ranndass.com";
                checkDomainWithImage(domain, "domainStatus");
            });
        </script>
    @endif
@endsection

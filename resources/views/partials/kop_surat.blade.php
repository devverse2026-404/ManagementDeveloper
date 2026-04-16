<div class="kop-surat" style="border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; width: 100%;">
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="width: 20%; text-align: left; vertical-align: middle;">
                @if(isset($company->logo) && $company->logo)
                    @php
                        $logoPath = public_path('storage/' . $company->logo);
                        if (!file_exists($logoPath)) {
                            $logoPath = storage_path('app/public/' . $company->logo);
                        }
                        
                        if (isset($pdf) && $pdf && file_exists($logoPath)) {
                            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
                            $data = file_get_contents($logoPath);
                            $logo_src = 'data:image/' . $type . ';base64,' . base64_encode($data);
                        } else {
                            $logo_src = asset('storage/' . $company->logo);
                        }
                    @endphp
                    <img src="{{ $logo_src }}" style="max-height: 80px; max-width: 120px;">
                @else
                    <!-- No Logo -->
                @endif
            </td>
            <td style="width: 80%; text-align: center; vertical-align: middle;">
                @php
                    $defaultCompanyName = config('app.name', 'Project Management');
                    $headerTitle = isset($company) ? ($company->header_title ?? $company->name ?? $defaultCompanyName) : $defaultCompanyName;
                    $subTitle = isset($company) ? ($company->header_subtitle ?? null) : null;
                    $address = isset($company) ? ($company->address ?? '') : '';
                    $phone = isset($company) ? ($company->phone ?? '') : '';
                    $email = isset($company) ? ($company->email ?? '') : '';
                @endphp

                <h1 style="margin: 0; padding: 0; font-size: 18pt; text-transform: uppercase; font-weight: bold;">
                    {{ $headerTitle }}
                </h1>
                <p style="margin: 5px 0 0 0; padding: 0; font-size: 10pt; line-height: 1.4;">
                    @if($subTitle)
                        {!! nl2br(e($subTitle)) !!}
                    @else
                        {!! nl2br(e(trim(($address ? $address . "\n" : '') . ($phone ? 'Telp: ' . $phone . ($email ? ' | Email: ' . $email : '') : $email)))) !!}
                    @endif
                </p>
            </td>
        </tr>
    </table>
</div>

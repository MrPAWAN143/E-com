{{-- resources/views/admin/saleData.blade.php
     Sample data below. Pass the same variable names from your controller to replace it. --}}
@php
    $stats = $stats ?? [
        ["Today's Sales", '₹ 8,45,320', '▲ 12.8% vs Yesterday'],
        ['This Month Sales', '₹ 2,86,54,120', '▲ 18.6% vs Last Month'],
        ["Today's Profit", '₹ 1,25,680', '▲ 10.4% vs Yesterday'],
        ['Total Stock Value', '₹ 14,52,63,000', '▲ 9.2% vs Last Month'],
        ['Total Customers', '3,568', '▲ 7.1% vs Last Month'],
        ['Customer Outstanding', '₹ 18,75,420', '▼ 3.4% vs Last Month'],
    ];

    // values in lakh
    $days   = $days   ?? ['01 Jul','02 Jul','03 Jul','04 Jul','05 Jul','06 Jul','07 Jul','08 Jul','09 Jul','10 Jul','11 Jul'];
    $sales  = $sales  ?? [5.5,10.5,11.5,14.8,12.5,15.8,13.5,11.8,17,16.5,20];
    $profit = $profit ?? [1,3.5,4,6,5,7.2,6.5,5.5,8,8.5,11];
    $salesMax = max(1, ceil(max($sales ?: [0]) / 5) * 5);
    $line = function ($values) use ($salesMax) {
        $step = 560 / max(1, count($values) - 1);
        return collect($values)->values()->map(fn ($v, $i) => round(40 + $i * $step, 1).','.round(190 - ($v / $salesMax) * 180, 1))->implode(' ');
    };

    $categories = $categories ?? [
        ['Gold Jewellery', '₹ 1,85,20,000', 65],
        ['Diamond', '₹ 51,20,000', 18],
        ['Silver', '₹ 28,50,000', 10],
        ['Platinum', '₹ 19,64,120', 7],
    ];
    $palette = ['var(--sd-brand)', 'var(--sd-navy)', '#F6B092', '#9AA1AE'];
    $start = 0; $slices = [];
    foreach ($categories as $i => $c) {
        $slices[] = $palette[$i % 4].' '.$start.'% '.($start + $c[2]).'%';
        $start += $c[2];
    }

    $collections = $collections ?? [['Cash','₹ 3,25,410',38], ['UPI / QR','₹ 2,75,320',32], ['Card','₹ 1,45,600',17], ['Bank Transfer','₹ 99,000',11]];
    $collectionTotal = $collectionTotal ?? '₹ 8,45,330';

    $topItems = $topItems ?? [['22K Gold Necklace','125.450','24,56,800'], ['22K Gold Bangles','98.350','18,75,600'], ['Diamond Ring','45.230','11,85,300'], ['18K Gold Chain','62.120','8,92,450'], ['Silver Anklets','150.800','6,25,120']];

    $stock = $stock ?? ['Total Items'=>'12,548', 'Total Net Weight'=>'1,245.680 gm', 'Gold Stock Value'=>'₹ 11,25,40,000', 'Silver Stock Value'=>'₹ 2,15,30,000', 'Diamond Stock Value'=>'₹ 85,20,000'];

    $lowStock = $lowStock ?? [['Gold Ring (G-1021)','22K','1.250','Low'], ['Gold Chain (C-551)','22K','2.100','Low'], ['Silver Payal (S-781)','999','5.500','Low'], ['Diamond Pendant (D-21)','18K','0.850','Critical']];
    $lowStockCount = $lowStockCount ?? 10;

    $monthly = $monthly ?? ['Jan'=>8.8,'Feb'=>12,'Mar'=>14,'Apr'=>14,'May'=>15.3,'Jun'=>12.8,'Jul'=>18.8];
    $monthlyMax = max(1, max($monthly ?: [0]));

    $transactions = $transactions ?? [
        ['INV-2026-0711-0234','Customer: Rajesh Gold Mart','₹ 1,25,680','11:25 AM'],
        ['INV-2026-0711-0233','Customer: Meena Jewellers','₹ 78,450','10:45 AM'],
        ['PUR-2026-0711-0156','Supplier: Sri Gold Suppliers','₹ 2,45,000','09:30 AM'],
        ['INV-2026-0711-0232','Customer: Ananya Jewellery','₹ 96,320','09:10 AM'],
        ['RCPT-2026-0711-0085','Customer: Kumar & Sons','₹ 1,85,000','08:55 AM'],
    ];

    // name, label, amount in lakh
    $branches = $branches ?? [['Main Branch','₹ 1,25,40,000',125.4], ['Anna Nagar','₹ 65,20,000',65.2], ['T.Nagar','₹ 48,75,000',48.75], ['Velachery','₹ 28,30,000',28.3], ['Tambaram','₹ 18,89,000',18.89]];
    $branchMax = max(1, max(array_column($branches, 2) ?: [0]));
@endphp

<style>
    /* Theme colours: change them here */
    .sd { --sd-brand:#EC7445; --sd-brand-dark:#C9532A; --sd-navy:#0B132B; --sd-ink:#2B2F38; --sd-soft:#FFF4EF;
          display:grid; grid-template-columns:repeat(12,minmax(0,1fr)); gap:12px; color:var(--sd-ink); font-size:13px; }
    .sd-card { grid-column:span 12; min-width:0; background:#fff; border:1px solid #EEE7E4; border-radius:12px; padding:14px; }
    .sd-stat { grid-column:span 6; color:#fff; border:0; background:linear-gradient(135deg,var(--sd-brand-dark),#B84620); }
    .sd-stat:nth-child(even) { background:linear-gradient(135deg,#27345C,var(--sd-navy)); }
    .sd-stat b { display:block; font-size:20px; margin:4px 0; }
    .sd h3 { font-weight:700; font-size:14px; margin-bottom:10px; }
    .sd-scroll { overflow-x:auto; }
    .sd table { width:100%; white-space:nowrap; }
    .sd th { text-align:left; background:var(--sd-soft); font-size:12px; }
    .sd th, .sd td { padding:7px 6px; border-bottom:1px solid #F3EEEC; }
    .sd .r { text-align:right; }
    .sd-row { display:flex; justify-content:space-between; align-items:center; gap:8px; padding:8px 0; border-bottom:1px solid #F3EEEC; }
    .sd-dot { display:inline-block; width:10px; height:10px; border-radius:50%; margin-right:6px; }
    .sd-donut { width:170px; height:170px; border-radius:50%; flex:none; display:grid; place-items:center; }
    .sd-donut span { width:90px; height:90px; border-radius:50%; background:#fff; display:grid; place-items:center; font-size:34px; }
    .sd-badge { padding:2px 10px; border-radius:6px; color:#fff; background:var(--sd-brand-dark); font-size:11px; }
    .sd-badge.critical { background:#C62828; }
    .sd-bars { display:flex; align-items:flex-end; gap:10px; height:180px; }
    .sd-bars div { flex:1; height:100%; display:flex; flex-direction:column; justify-content:flex-end; align-items:center; font-size:11px; }
    .sd-bars i { display:block; width:100%; max-width:26px; background:var(--sd-brand); border-radius:4px 4px 0 0; }
    .sd-track { flex:1; height:14px; }
    .sd-track i { display:block; height:100%; border-radius:0 4px 4px 0; background:var(--sd-brand); }
    @media (min-width:768px) { .sd-stat { grid-column:span 4; } .sd-md { grid-column:span 6; } }
    @media (min-width:1280px) { .sd-stat { grid-column:span 2; } .sd-wide { grid-column:span 5; } .sd-third { grid-column:span 4; } .sd-narrow { grid-column:span 3; } }
</style>

<div class="sd">
    @foreach ($stats as [$label, $value, $change])
        <div class="sd-card sd-stat">
            <div>{{ $label }}</div>
            <b>{{ $value }}</b>
            <small>{{ $change }}</small>
        </div>
    @endforeach

    <div class="sd-card sd-wide">
        <h3>Sales Overview (This Month)</h3>
        <div><span class="sd-dot" style="background:var(--sd-brand)"></span>Sales (₹) &nbsp; <span class="sd-dot" style="background:var(--sd-navy)"></span>Profit (₹)</div>
        <svg viewBox="0 0 620 220" style="width:100%" role="img" aria-label="Sales and profit this month">
            @for ($g = 0; $g <= 4; $g++)
                <line x1="40" x2="600" y1="{{ 190 - $g * 45 }}" y2="{{ 190 - $g * 45 }}" stroke="#EEE7E4" />
                <text x="0" y="{{ 194 - $g * 45 }}" font-size="12" fill="#6B7280">{{ $salesMax * $g / 4 }}L</text>
            @endfor
            <polygon points="40,190 {{ $line($sales) }} 600,190" style="fill:var(--sd-brand);opacity:.15" />
            <polyline points="{{ $line($sales) }}" fill="none" stroke-width="3" style="stroke:var(--sd-brand)" />
            <polyline points="{{ $line($profit) }}" fill="none" stroke-width="3" style="stroke:var(--sd-navy)" />
            @foreach ($days as $i => $day)
                @if ($i % 2 === 0)
                    <text x="{{ 40 + $i * 560 / max(1, count($days) - 1) }}" y="212" text-anchor="middle" font-size="12" fill="#6B7280">{{ $day }}</text>
                @endif
            @endforeach
        </svg>
    </div>

    <div class="sd-card sd-md sd-third">
        <h3>Sales by Category</h3>
        <div style="display:flex;flex-wrap:wrap;gap:14px;align-items:center">
            <div class="sd-donut" style="background:conic-gradient({{ implode(',', $slices) }})"><span>💎</span></div>
            <div style="flex:1;min-width:150px">
                @foreach ($categories as $i => [$name, $amount, $pct])
                    <div class="sd-row">
                        <div><span class="sd-dot" style="background:{{ $palette[$i % 4] }}"></span>{{ $name }}<br><small>{{ $amount }}</small></div>
                        <strong>{{ $pct }}%</strong>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="sd-card sd-md sd-narrow">
        <h3>Collection Summary (Today)</h3>
        @foreach ($collections as [$mode, $amount, $pct])
            <div class="sd-row"><span style="flex:1">{{ $mode }}</span><strong>{{ $amount }}</strong><span>{{ $pct }}%</span></div>
        @endforeach
        <div class="sd-row"><strong>Total Collection</strong><strong style="color:var(--sd-brand-dark);font-size:17px">{{ $collectionTotal }}</strong></div>
    </div>

    <div class="sd-card sd-md sd-third">
        <h3>Top 5 Best Selling Items</h3>
        <div class="sd-scroll"><table>
            <tr><th>#</th><th>Item Name</th><th>Net Wt (gm)</th><th class="r">Sales (₹)</th></tr>
            @foreach ($topItems as [$name, $weight, $amount])
                <tr><td>{{ $loop->iteration }}</td><td>{{ $name }}</td><td>{{ $weight }}</td><td class="r">{{ $amount }}</td></tr>
            @endforeach
        </table></div>
    </div>

    <div class="sd-card sd-md sd-third">
        <h3>Stock Summary</h3>
        @foreach ($stock as $label => $value)
            <div class="sd-row"><span>{{ $label }}</span><strong>{{ $value }}</strong></div>
        @endforeach
    </div>

    <div class="sd-card sd-md sd-third" style="background:var(--sd-soft)">
        <h3 style="color:#C62828">🔔 Low Stock Alert ({{ $lowStockCount }} Items)</h3>
        <div class="sd-scroll"><table>
            <tr><th>Item Name</th><th>Purity</th><th>Net Wt (gm)</th><th>Status</th></tr>
            @foreach ($lowStock as [$name, $purity, $weight, $status])
                <tr><td>{{ $name }}</td><td>{{ $purity }}</td><td>{{ $weight }}</td><td><span class="sd-badge {{ strtolower($status) }}">{{ $status }}</span></td></tr>
            @endforeach
        </table></div>
    </div>

    <div class="sd-card sd-md sd-narrow">
        <h3>Monthly Profit Trend (₹ Lakh)</h3>
        <div class="sd-bars">
            @foreach ($monthly as $month => $value)
                <div><span>{{ $value }}</span><i style="height:{{ $value / $monthlyMax * 80 }}%"></i>{{ $month }}</div>
            @endforeach
        </div>
    </div>

    <div class="sd-card sd-wide">
        <h3>Recent Transactions</h3>
        <div class="sd-scroll"><table>
            @foreach ($transactions as [$no, $party, $amount, $time])
                <tr><td><strong>{{ $no }}</strong></td><td>{{ $party }}</td><td class="r">{{ $amount }}</td><td class="r">{{ $time }}</td></tr>
            @endforeach
        </table></div>
    </div>

    <div class="sd-card sd-third">
        <h3>Branch Wise Sales (This Month)</h3>
        @foreach ($branches as [$name, $label, $amount])
            <div class="sd-row">
                <span style="width:80px">{{ $name }}</span>
                <span class="sd-track"><i style="width:{{ $amount / $branchMax * 100 }}%"></i></span>
                <small>{{ $label }}</small>
            </div>
        @endforeach
    </div>
</div>
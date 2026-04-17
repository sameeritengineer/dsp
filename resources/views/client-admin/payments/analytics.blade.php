@extends('client.layouts.app')

@section('title', 'Revenue Analytics')

@section('content')
<div style="background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); padding: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Revenue Analytics</h2>
        <a href="{{ route('client-admin.payments.index') }}" class="button-secondary" style="font-size: 13px; padding: 8px 12px;">← Back to Revenue</a>
    </div>

    <!-- Grouping Selector -->
    <form method="GET" action="{{ route('client-admin.payments.analytics') }}" style="margin-bottom: 20px;">
        <div style="display: flex; gap: 16px; align-items: flex-end; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 200px;">
                <label for="group_by" style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px;">Group By:</label>
                <select id="group_by" name="group_by" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;" onchange="this.form.submit()">
                    <option value="daily" @selected($groupBy === 'daily')>Daily</option>
                    <option value="monthly" @selected($groupBy === 'monthly')>Monthly</option>
                    <option value="yearly" @selected($groupBy === 'yearly')>Yearly</option>
                </select>
            </div>

            <div style="flex: 1; min-width: 150px;">
                <label for="from_date" style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px;">From Date:</label>
                <input type="date" id="from_date" name="from_date" value="{{ $fromDate }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
            </div>

            <div style="flex: 1; min-width: 150px;">
                <label for="to_date" style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 14px;">To Date:</label>
                <input type="date" id="to_date" name="to_date" value="{{ $toDate }}" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 6px;">
            </div>

            <button type="submit" class="button" style="padding: 8px 16px;">Filter</button>
            <a href="{{ route('client-admin.payments.analytics') }}" class="button-secondary" style="padding: 8px 16px; margin: 0; text-decoration: none;">Clear</a>
        </div>
    </form>

    <!-- Total Revenue Card -->
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; margin-bottom: 20px; padding: 20px; border-radius: 8px;">
        <p style="margin: 0; color: rgba(255,255,255,0.8); font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">Total Revenue</p>
        <h3 style="font-size: 28px; margin: 8px 0 0 0; color: white;">₹{{ number_format($totalRevenue / 100, 2) }}</h3>
    </div>

    <!-- Data Table -->
    @if($groupedData->count() > 0)
        <div style="background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); overflow: hidden; margin-bottom: 20px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8f9fa; border-bottom: 1px solid #e5e7eb;">
                    <tr>
                        <th style="padding: 16px; text-align: left; font-weight: 600; color: #333; font-size: 13px;">
                            @if($groupBy === 'daily')
                                Date
                            @elseif($groupBy === 'yearly')
                                Year
                            @else
                                Month
                            @endif
                        </th>
                        <th style="padding: 16px; text-align: right; font-weight: 600; color: #333; font-size: 13px;">Transactions</th>
                        <th style="padding: 16px; text-align: right; font-weight: 600; color: #333; font-size: 13px;">Total Amount</th>
                        <th style="padding: 16px; text-align: right; font-weight: 600; color: #333; font-size: 13px;">Average Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($groupedData as $data)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 16px; color: #333;">
                                <strong>{{ $data['period'] }}</strong>
                            </td>
                            <td style="padding: 16px; text-align: right; color: #666;">
                                <span style="display: inline-block; background: #e0e7ff; color: #3730a3; padding: 6px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                    {{ $data['transaction_count'] }}
                                </span>
                            </td>
                            <td style="padding: 16px; text-align: right;">
                                <span style="color: #10b981; font-weight: bold; font-size: 14px;">
                                    ₹{{ number_format($data['total_amount'] / 100, 2) }}
                                </span>
                            </td>
                            <td style="padding: 16px; text-align: right; color: #666;">
                                ₹{{ number_format($data['average_amount'] / 100, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Summary Stats -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
            <div style="background: #f0fdf4; border-left: 4px solid #10b981; padding: 18px; border-radius: 8px;">
                <p style="color: #666; font-size: 12px; text-transform: uppercase; margin: 0 0 8px 0;">Total Transactions</p>
                <h3 style="margin: 0; color: #10b981; font-size: 24px;">{{ $groupedData->sum('transaction_count') }}</h3>
            </div>

            <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 18px; border-radius: 8px;">
                <p style="color: #666; font-size: 12px; text-transform: uppercase; margin: 0 0 8px 0;">Average per Period</p>
                <h3 style="margin: 0; color: #f59e0b; font-size: 24px;">
                    ₹{{ number_format($groupedData->sum('total_amount') / max($groupedData->count(), 1) / 100, 2) }}
                </h3>
            </div>

            <div style="background: #f3f4f6; border-left: 4px solid #6b7280; padding: 18px; border-radius: 8px;">
                <p style="color: #666; font-size: 12px; text-transform: uppercase; margin: 0 0 8px 0;">Periods</p>
                <h3 style="margin: 0; color: #6b7280; font-size: 24px;">{{ $groupedData->count() }}</h3>
            </div>
        </div>
    @else
        <div style="background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); padding: 40px; text-align: center;">
            <p style="color: #666; font-size: 16px;">No payment data available for the selected period.</p>
        </div>
    @endif
</div>
@endsection

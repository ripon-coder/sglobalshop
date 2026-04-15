<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel</title>
    <meta http-equiv="Content-Type" content="text/html;"/>
    <meta charset="UTF-8">
	<style media="all">
		@font-face {
            font-family: 'Roboto';
            src: url("{{ static_asset('fonts/Roboto-Regular.ttf') }}") format("truetype");
            font-weight: normal;
            font-style: normal;
        }
        *{
            margin: 0;
            padding: 0;
            line-height: 1.3;
            font-family: 'Roboto';
            color: #333542!important;
        }
		body{
			font-size: .875rem;
		}
		.gry-color *,
		.gry-color{
			color:#878f9c;
		}
		table{
			width: 100%;
		}
		table th{
			font-weight: normal;
		}
		table.padding th{
			padding: .5rem .7rem;
		}
		table.padding td{
			padding: .7rem;
		}
		table.sm-padding td{
			padding: .2rem .7rem;
		}
		.border-bottom td,
		.border-bottom th{
			border-bottom:1px solid #eceff4;
		}
		.text-left{
			text-align:left;
		}
		.text-right{
			text-align:right;
		}
		.small{
			font-size: .85rem;
		}
		.currency{

		}
	</style>
</head>
<body>
	<div>
		@php
			$logo = get_setting('header_logo');
		@endphp
		<div style="color: #333542;background: #eceff4;padding: 1.5rem;">
			<table style="width: 100%;">
				<tr>
					<td style="color:#333542!important">
						@if($logo != null)
							<img loading="lazy"  src="{{ uploaded_asset($logo) }}" height="40" style="color: #333542;display:inline-block;">
						@else
							<img loading="lazy"  src="{{ static_asset('assets/img/logo.png') }}" height="40" style="color: #333542;display:inline-block;">
						@endif
					</td>
				</tr>
			</table>
			<table style="width: 100%;">
				<tr>
					<td style="color: #333542;font-size: 1.2rem;" class="strong">{{ get_setting('site_name') }}</td>
					<td style="color: #333542;" class="text-right"></td>
				</tr>
				<tr>
					<td style="color: #333542;" class="gry-color small">{{ get_setting('contact_address') }}</td>
					<td style="color: #333542;" class="text-right"></td>
				</tr>
				<tr>
					<td style="color: #333542;" class="gry-color small">{{  translate('Email') }}: {{ get_setting('contact_email') }}</td>
					<td style="color: #333542;" class="text-right small"><span class="gry-color small">{{  translate('Order ID') }}:</span> <span class="strong">{{ $order->code }}</span></td>
				</tr>
				<tr>
					<td style="color: #333542;" class="gry-color small">{{  translate('Phone') }}: {{ get_setting('contact_phone') }}</td>
					<td style="color: #333542;" class="text-right small"><span class="gry-color small">{{  translate('Order Date') }}:</span> <span class=" strong">{{ date('d-m-Y', $order->date) }}</span></td>
				</tr>
			</table>

		</div>

		<div style="color: #333542;padding: 1.5rem;padding-bottom: 0">
            <table style="width: 100%;">
				@php
					$shipping_address = json_decode($order->shipping_address);
				@endphp
				@php
					$stateForms = [
						'alabama' => 'AL',
						'alaska' => 'AK',
						'arizona' => 'AZ',
						'arkansas' => 'AR',
						'california' => 'CA',
						'canal zone' => 'CZ',
						'colorado' => 'CO',
						'connecticut' => 'CT',
						'delaware' => 'DE',
						'district of columbia' => 'DC',
						'florida' => 'FL',
						'georgia' => 'GA',
						'guam' => 'GU',
						'hawaii' => 'HI',
						'idaho' => 'ID',
						'illinois' => 'IL',
						'indiana' => 'IN',
						'iowa' => 'IA',
						'kansas' => 'KS',
						'kentucky' => 'KY',
						'louisiana' => 'LA',
						'maine' => 'ME',
						'maryland' => 'MD',
						'massachusetts' => 'MA',
						'michigan' => 'MI',
						'minnesota' => 'MN',
						'mississippi' => 'MS',
						'missouri' => 'MO',
						'montana' => 'MT',
						'nebraska' => 'NE',
						'nevada' => 'NV',
						'new hampshire' => 'NH',
						'new jersey' => 'NJ',
						'new mexico' => 'NM',
						'new york' => 'NY',
						'north carolina' => 'NC',
						'north dakota' => 'ND',
						'ohio' => 'OH',
						'oklahoma' => 'OK',
						'oregon' => 'OR',
						'pennsylvania' => 'PA',
						'puerto rico' => 'PR',
						'rhode island' => 'RI',
						'south carolina' => 'SC',
						'south dakota' => 'SD',
						'tennessee' => 'TN',
						'texas' => 'TX',
						'utah' => 'UT',
						'vermont' => 'VT',
						'virgin islands' => 'VI',
						'virginia' => 'VA',
						'washington' => 'WA',
						'west virginia' => 'WV',
						'wisconsin' => 'WI',
						'wyoming' => 'WY',
					];
				@endphp
				<tr><td style="color: #333542;" class="strong small gry-color">{{ translate('Bill to') }}:</td></tr>
				<tr><td style="color: #333542;" class="strong">{{ $shipping_address->name }}</td></tr>
				<tr><td style="color: #333542;" class="gry-color small">{{ $shipping_address->address }}, {{ $shipping_address->city }}, {{ isset($stateForms[strtolower($shipping_address->state)])?$stateForms[strtolower($shipping_address->state)]:$shipping_address->state }}
			 	{{ $shipping_address->postal_code }}</td></tr>
				<tr><td style="color: #333542;" class="gry-color small">{{ translate('Email') }}: {{ $shipping_address->email }}</td></tr>
				<tr><td style="color: #333542;" class="gry-color small">{{ translate('Phone') }}: {{ $shipping_address->phone }}</td></tr>
			</table>
		</div>

	    <div style="color: #333542;padding: 1.5rem;">
			<table style="width: 100%;" class="padding text-left small border-bottom">
				<thead>
	                <tr class="gry-color" style="color: #333542;background: #eceff4;">
	                    <th style="color: #333542!important" width="35%">{{ translate('Product Name') }}</th>
						<th style="color: #333542!important" width="15%">{{ translate('Delivery Type') }}</th>
	                    <th style="color: #333542!important" width="10%">{{ translate('Qty') }}</th>
	                    <th style="color: #333542!important" width="15%">{{ translate('Unit Price') }}</th>
	                    <th style="color: #333542!important" width="10%">{{ translate('Tax') }}</th>
	                    <th style="color: #333542!important" width="15%" class="text-right">{{ translate('Total') }}</th>
	                </tr>
				</thead>
				<tbody class="strong">
	                @foreach ($order->orderDetails as $key => $orderDetail)
		                @if ($orderDetail->product != null)
							<tr class="">
								<td style="color:#333542!important">{{ $orderDetail->product->getTranslation('name') }} @if($orderDetail->variation != null) ({{ $orderDetail->variation }}) @endif</td>
								<td style="color:#333542!important">
									@if ($order->shipping_type != null && $order->shipping_type == 'home_delivery')
										{{ translate('Home Delivery') }}
									@elseif ($order->shipping_type == 'pickup_point')
										@if ($order->pickup_point != null)
											{{ $order->pickup_point->getTranslation('name') }} ({{ translate('Pickip Point') }})
										@endif
									@endif
								</td>
								<td style="color: #333542;" class="gry-color">{{ $orderDetail->quantity }}</td>
								<td style="color: #333542;" class="gry-color currency">{{ single_price($orderDetail->price/$orderDetail->quantity) }}</td>
								<td style="color: #333542;" class="gry-color currency">{{ single_price($orderDetail->tax/$orderDetail->quantity) }}</td>
			                    <td style="color: #333542;" class="text-right currency">{{ single_price($orderDetail->price+$orderDetail->tax) }}</td>
							</tr>
		                @endif
					@endforeach
	            </tbody>
			</table>
		</div>

	    <div style="color: #333542;padding:0 1.5rem;">
	        <table style="color: #333542;width: 40%;margin-left:auto;" class="text-right sm-padding small strong">
		        <tbody>
			        <tr>
			            <th style="color: #333542!important" class="gry-color text-left">{{ translate('Sub Total') }}</th>
			            <td style="color: #333542;" class="currency">{{ single_price($order->orderDetails->sum('price')) }}</td>
			        </tr>
			        <tr>
			            <th style="color: #333542!important" class="gry-color text-left">{{ translate('Shipping Cost') }}</th>
			            <td style="color: #333542;" class="currency">{{ single_price($order->orderDetails->sum('shipping_cost')) }}</td>
			        </tr>
			        <tr class="border-bottom">
			            <th style="color: #333542!important" class="gry-color text-left">{{ translate('Total Tax') }}</th>
			            <td style="color: #333542;" class="currency">{{ single_price($order->orderDetails->sum('tax')) }}</td>
			        </tr>
                    <tr class="border-bottom">
			            <th style="color: #333542!important" class="gry-color text-left">{{ translate('Coupon') }}</th>
			            <td style="color: #333542;" class="currency">{{ single_price($order->coupon_discount) }}</td>
			        </tr>
			        <tr>
			            <th style="color: #333542!important" class="text-left strong">{{ translate('Grand Total') }}</th>
			            <td style="color: #333542;" class="currency">{{ single_price($order->grand_total) }}</td>
			        </tr>
		        </tbody>
		    </table>
	    </div>

	</div>
</body>
</html>

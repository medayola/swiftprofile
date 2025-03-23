@component('mail::message')

@if($type == 'user')
#Hello {{$name}},

Your manual transaction of {{$symbol}}{{number_format($amount)}} was successful, below are your order ({{$order_id}}) details;

<table style="width: 100%;border-collapse: collapse;border: 1px solid black; text-align: center;">
	<thead style="text-align: center;">
		<tr style="background: steelblue; color:#fff;">
			<th>#</th>
			<th>PackageName</th>
			<th>Category</th>
			<th>Unit Price</th>
			
		</tr>
	</thead>
	<tbody style="text-align: center;">
		<?php $no =1; ?>

			@foreach($order_details as $select)
<tr>
<td>{{$no}}</td>
<td>{{$select->p_name}}</td>
<td>{{$select->category_name}}</td>
<td>{{$symbol}}{{number_format($select->detail_price,2) }}</td>
</tr>
<?php $no++; ?>

@endforeach
<tr>
<td></td>
<td></td>
<td></td>
<td></td>

</tr>
<tr>
<td></td>
<td></td>
<td></td>
<td></td>

</tr>
			
<tr>
<td></td>
<td></td>
<td>Amount Paid</td>
<td>{{$symbol}}{{number_format($amount,2)}}</td>
</tr>

<tr>
<td></td>
<td></td>
<td>Total Amount</td>
<td>{{$symbol}}{{number_format($total_amount,2)}}</td>
</tr>

	</tbody>
</table>



@else

#Hello Admin,

Manual Order of {{$symbol}}{{number_format($amount)}} was made by {{auth()->guard('admin')->user()->name}}, ORDER ID {{$order_id}}


<table style="width: 100%;border-collapse: collapse;border: 1px solid black; text-align: center;">
	<thead style="text-align: center;">
		<tr style="background: steelblue; color:#fff;">
			<th>#</th>
			<th>PackageName</th>
			<th>Category</th>
			<th>Unit Price</th>
			
		</tr>
	</thead>
	<tbody style="text-align: center;">
		<?php $no =1; ?>

			@foreach($order_details as $select)
<tr>
<td>{{$no}}</td>
<td>{{$select->p_name}}</td>
<td>{{$select->category_name}}</td>
<td>{{$symbol}}{{number_format($select->detail_price,2) }}</td>
</tr>
<?php $no++; ?>

@endforeach
<tr>
<td></td>
<td></td>
<td></td>
<td></td>

</tr>
<tr>
<td></td>
<td></td>
<td></td>
<td></td>

</tr>
			
<tr>
<td></td>
<td></td>
<td>Amount Paid</td>
<td>{{$symbol}}{{number_format($amount,2)}}</td>
</tr>

<tr>
<td></td>
<td></td>
<td>Total Amount</td>
<td>{{$symbol}}{{number_format($total_amount,2)}}</td>
</tr>

	</tbody>
</table>


@endif
<br/>
Best Regards,<br>
Olly from SwiftProfile.  
@endcomponent

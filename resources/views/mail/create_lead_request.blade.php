<x-mail::message>
# Request for Lead Creation

<table class="requestTable">
    <tr>
        <th colspan="2">Lead Details</th>
    </tr>
    <tr>
        <th>First Name</th>
        <td>{{ $request['firstName'] }}</td>
    </tr>
    <tr>
        <th>Last Name</th>
        <td>{{ $request['lastName'] }}</td>
    </tr>
    <tr>
        <th>Email</th>
        <td>{{ $request['email'] }}</td>
    </tr>
    <tr>
        <th>Phone No</th>
        <td>{{ $request['phoneNo'] }}</td>
    </tr>
    <tr>
        <th>Country</th>
        <td>{{ $request['country'] }}</td>
    </tr>
    <tr>
        <th>Reason for Lead Creation</th>
        <td>{{ $request['reason'] }}</td>
    </tr>
    <tr>
        <th>Lead Category</th>
        <td>{{ $request['leadCategory'] }}</td>
    </tr>
    <tr>
        <th>Requested By</th>
        <td>{{ $request['requestedBy'] }}</td>
    </tr>
</table>
@php
 $url = route('view_request_lead_creation', ['id' => $request['uid']]);
@endphp
<br>
<br>
<x-mail::button :url="$url">
Open Request
</x-mail::button>

</x-mail::message>

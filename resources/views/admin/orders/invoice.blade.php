<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>

    <style>

        body{
            font-family: Arial, sans-serif;
        }

        .container{
            width:100%;
        }

        .header{
            text-align:center;
            margin-bottom:30px;
        }

        .card{
            border:1px solid #ddd;
            padding:20px;
        }

        table{
            width:100%;
            border-collapse: collapse;
            margin-top:20px;
        }

        table, th, td{
            border:1px solid #ddd;
        }

        th, td{
            padding:10px;
        }

    </style>

</head>
<body>

<div class="container">

    <div class="header">

        <h1>Smart Delivery Invoice</h1>

        <p>Order #{{ $order->id }}</p>

    </div>

    <div class="card">

        <h3>Customer Details</h3>

        <p>
            Name:
            {{ $order->customer_name }}
        </p>

        <p>
            Phone:
            {{ $order->customer_phone }}
        </p>

        <p>
            Address:
            {{ $order->delivery_address }}
        </p>

        <table>

            <tr>
                <th>Order ID</th>
                <th>Status</th>
                <th>Date</th>
            </tr>

            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>{{ $order->created_at }}</td>
            </tr>

        </table>

        <h2 style="margin-top:20px;">
            Delivery Charge: ₹100
        </h2>

    </div>

</div>

</body>
</html>
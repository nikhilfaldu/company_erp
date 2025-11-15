<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UEST</title>
    <link href="{{asset('images/favicon.ico')}}" rel="icon">
    <link href="{{asset('images/favicon.ico')}}" rel="apple-touch-icon">
    <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/adminlte.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">
    <style>
        .login-box-body {
            border: 1px solid rgba(0, 40, 100, 0.12) !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, .1), 0 4px 6px -2px rgba(0, 0, 0, .05) !important;
            border-radius: 3px;
        }

        .login,
        .image {
            min-height: 100vh;
        }

        .bg-image {
            background-size: cover;
            background-position: center center;
        }

        .content {
            text-align: center;
        }

        .custom-control {
            text-align: left;
        }

        .login-page a.btn-link {
            text-decoration: none;
            color: #000 /*finder */;
            font-size: 16px;
        }

        .forget {
            text-align: center;
        }
    </style>
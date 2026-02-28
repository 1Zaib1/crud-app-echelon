@extends('layouts.app')

@section('title', 'Account — ÉCHELON')

@section('content')

<style>
.account-wrapper {
    max-width: 600px;
    margin: 60px auto;
    padding: 40px;
    background: #faf7f2;
    border: 1px solid rgba(0,0,0,0.1);
    border-radius: 12px;
    font-family: "Georgia", serif;
}

.account-wrapper h2 {
    font-size: 24px;
    margin-bottom: 20px;
}

.account-wrapper p {
    font-size: 18px;
    margin-bottom: 12px;
}
</style>

<div class="account-wrapper">
    <h2>Account Profile</h2>
    <p><strong>Name:</strong> Aisah Khan</p>
    <p><strong>Email:</strong> aisah@example.com</p>
    <p><strong>Member Since:</strong> January 2026</p>
</div>

@endsection

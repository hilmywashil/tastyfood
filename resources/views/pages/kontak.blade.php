@extends('layouts.page')

@section('title', 'Kontak')

@section('page-title', 'KONTAK KAMI')

@section('content')
    <section class="wrapper-white-1">
        <div class="contact">
            <h1>KONTAK KAMI</h1>

            @if (session('success'))
                <div class="badge-success">
                    Pesan Anda telah terkirim!
                </div>
            @endif
            <form class="contact-form" action="{{ route('kontak.store') }}" method="POST">
                @csrf
                <div class="form-grid">

                    <div class="form-left">
                        <input type="text" name="subjek" placeholder="Subject">
                        <input type="text" name="nama" placeholder="Name">
                        <input type="email" name="email" placeholder="Email">
                    </div>

                    <div class="form-right">
                        <textarea name="pesan" placeholder="Message"></textarea>
                    </div>

                </div>

                <button type="submit" class="btn-black">KIRIM PESAN</button>

            </form>
        </div>
    </section>
    <section class="wrapper-white-1" style="padding: 50px 20px 100px 20px">
        <div class="contact-info">
            <div class="contact-card">
                <img src="{{ asset('images/envelope.png') }}" alt="Contact">
                <h2>EMAIL</h2>
                <p>admin@dapurrasa.com</p>
            </div>
            <div class="contact-card">
                <img src="{{ asset('images/phone.png') }}" alt="Contact">
                <h2>PHONE</h2>
                <p>+62 812-3456-7890</p>
            </div>
            <div class="contact-card">
                <img src="{{ asset('images/maps.png') }}" alt="Contact">
                <h2>LOCATION</h2>
                <p>CyberLabs, Kota Bandung</p>
            </div>
        </div>
    </section>
    <section class="wrapper-white-2">
        <div class="maps">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d990.1397016964295!2d107.66334356955295!3d-6.943211399566049!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e7c381e3c323%3A0x5f5160f6c9796e4b!2sCYBERLABS%20-%20Jasa%20Digital%20Marketing%20%7C%20Jasa%20Pembuatan%20Website%20%7C%20Jasa%20Pembuatan%20Aplikasi!5e0!3m2!1sid!2sid!4v1772864065271!5m2!1sid!2sid"
                style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>
@endsection
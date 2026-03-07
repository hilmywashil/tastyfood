@extends('layouts.page')

@section('title', 'Tentang')

@section('page-title', 'TENTANG KAMI')

@section('content')
    <section class="wrapper-white-2">
        <div class="tentang" data-aos="fade-up">
            <div class="left">
                <h1>TASTY FOOD</h1>
                <p><strong>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aperiam, doloribus temporibus harum
                        exercitationem animi error veniam ea rerum quo ratione. Corporis repellat temporibus nostrum
                        deleniti vero nisi quos nihil dolore.</strong></p>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Perferendis officia ipsum cupiditate a
                    voluptate repellendus velit praesentium blanditiis, exercitationem atque assumenda? Porro sint deserunt
                    aut quidem exercitationem repellat perferendis eos.</p>
            </div>
            <div class="right">
                <img src="{{ asset('images/bg.jpg') }}" alt="Tentang">
                <img src="{{ asset('images/bg.jpg') }}" alt="Tentang">
            </div>
        </div>
    </section>
    <section class="wrapper-white-1" style="padding: 100px 20px 50px 20px">
        <div class="visi" data-aos="fade-up">
            <div class="left">
                <img src="{{ asset('images/bg.jpg') }}" alt="Tentang">
                <img src="{{ asset('images/bg.jpg') }}" alt="Tentang">
            </div>
            <div class="right">
                <h1>VISI</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Perferendis officia ipsum cupiditate a
                    voluptate repellendus velit praesentium blanditiis, exercitationem atque assumenda? Porro sint deserunt
                    aut quidem exercitationem repellat perferendis eos.</p>
            </div>
        </div>
    </section>
    <section class="wrapper-white-1" style="padding: 50px 20px 100px 20px">
        <div class="misi" data-aos="fade-up">
            <div class="left">
                <h1>MISI</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Perferendis officia ipsum cupiditate a
                    voluptate repellendus velit praesentium blanditiis, exercitationem atque assumenda? Porro sint deserunt
                    aut quidem exercitationem repellat perferendis eos.</p>

            </div>
            <div class="right">
                <img src="{{ asset('images/bg.jpg') }}" alt="Tentang">
            </div>
        </div>
    </section>
@endsection
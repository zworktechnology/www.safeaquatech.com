@extends('layouts.site')

@section('content')
    <x-site.page-hero title="Dealership Interested Form" />

    <section class="section" style="padding-block: 3rem 2rem">
        <div class="wrap" style="max-width: 960px">
            <form class="form" method="POST" action="{{ route('dealership.store') }}">
                @csrf
                <label class="half"><span>Full Name <i>*</i></span><input name="name" autocomplete="name" required value="{{ old('name') }}"></label>
                <label class="half"><span>Company Name <i>*</i></span><input name="company_name" autocomplete="organization" placeholder="M/s. XYZ pvt Ltd" required value="{{ old('company_name') }}"></label>
                <label><span>Office Address <i>*</i></span><input name="office_address" autocomplete="street-address" required value="{{ old('office_address') }}"></label>
                <label><span>Work Area <i>*</i></span><input name="work_area" required value="{{ old('work_area') }}"></label>
                <label class="half"><span>Date of Birth <i>*</i></span><input type="date" name="date_of_birth" required value="{{ old('date_of_birth') }}"></label>
                <label class="half"><span>Wedding Day <i>*</i></span><input type="date" name="weeding_date" required value="{{ old('weeding_date') }}"></label>
                <label class="third"><span>Phone Number <i>*</i></span><input type="number" inputmode="tel" name="phone_number" required value="{{ old('phone_number') }}"></label>
                <label class="third"><span>WhatsApp Number <i>*</i></span><input type="number" inputmode="tel" name="whats_app" required value="{{ old('whats_app') }}"></label>
                <label class="third"><span>Interested In <i>*</i></span>
                    <select name="interested_in">
                        @foreach (['Dealer', 'Free Launcher', 'No'] as $option)
                            <option value="{{ $option }}" @if (old('interested_in') === $option) selected @endif>{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="btn btn-primary" type="submit" value="Send Mail" name="submit">Send Enquiry</button>
            </form>
        </div>
    </section>
@endsection

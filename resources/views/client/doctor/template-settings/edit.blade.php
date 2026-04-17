@extends('client.layouts.app')

@section('title', 'Doctor Template Settings')

@section('content')
    <form action="{{ route('client.doctor.template-settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <h2>Doctor Section Titles</h2>
            <p style="color:#666; margin-bottom: 14px;">These values are used in doctor website templates. Leave blank to use default text.</p>

            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px;">
                <div class="form-group">
                    <label for="about_label">About Label</label>
                    <input id="about_label" type="text" name="about_label" value="{{ old('about_label', optional($client->doctorTemplateSetting)->about_label ?? 'About the Specialist') }}">
                </div>
                <div class="form-group">
                    <label for="about_heading">About Heading</label>
                    <input id="about_heading" type="text" name="about_heading" value="{{ old('about_heading', optional($client->doctorTemplateSetting)->about_heading ?? 'Clinical Profile') }}">
                </div>

                <div class="form-group">
                    <label for="services_label">Services Label</label>
                    <input id="services_label" type="text" name="services_label" value="{{ old('services_label', optional($client->doctorTemplateSetting)->services_label ?? 'Treatment Menu') }}">
                </div>
                <div class="form-group">
                    <label for="services_heading">Services Heading</label>
                    <input id="services_heading" type="text" name="services_heading" value="{{ old('services_heading', optional($client->doctorTemplateSetting)->services_heading ?? 'Services and Procedures') }}">
                </div>

                <div class="form-group">
                    <label for="team_heading">Team Heading</label>
                    <input id="team_heading" type="text" name="team_heading" value="{{ old('team_heading', optional($client->doctorTemplateSetting)->team_heading ?? 'Team Members') }}">
                </div>
                <div class="form-group">
                    <label for="timings_heading">Clinic Timings Heading</label>
                    <input id="timings_heading" type="text" name="timings_heading" value="{{ old('timings_heading', optional($client->doctorTemplateSetting)->timings_heading ?? 'Clinic Timings') }}">
                </div>

                <div class="form-group">
                    <label for="testimonials_label">Testimonials Label</label>
                    <input id="testimonials_label" type="text" name="testimonials_label" value="{{ old('testimonials_label', optional($client->doctorTemplateSetting)->testimonials_label ?? 'Patient Voices') }}">
                </div>
                <div class="form-group">
                    <label for="testimonials_heading">Testimonials Heading</label>
                    <input id="testimonials_heading" type="text" name="testimonials_heading" value="{{ old('testimonials_heading', optional($client->doctorTemplateSetting)->testimonials_heading ?? 'Testimonials') }}">
                </div>

                <div class="form-group">
                    <label for="gallery_label">Gallery Label</label>
                    <input id="gallery_label" type="text" name="gallery_label" value="{{ old('gallery_label', optional($client->doctorTemplateSetting)->gallery_label ?? 'Gallery') }}">
                </div>
                <div class="form-group">
                    <label for="gallery_heading">Gallery Heading</label>
                    <input id="gallery_heading" type="text" name="gallery_heading" value="{{ old('gallery_heading', optional($client->doctorTemplateSetting)->gallery_heading ?? 'Clinic Visual Tour') }}">
                </div>

                <div class="form-group">
                    <label for="faq_label">FAQ Label</label>
                    <input id="faq_label" type="text" name="faq_label" value="{{ old('faq_label', optional($client->doctorTemplateSetting)->faq_label ?? 'FAQ') }}">
                </div>
                <div class="form-group">
                    <label for="faq_heading">FAQ Heading</label>
                    <input id="faq_heading" type="text" name="faq_heading" value="{{ old('faq_heading', optional($client->doctorTemplateSetting)->faq_heading ?? 'Common Questions') }}">
                </div>

                <div class="form-group">
                    <label for="contact_label">Contact Label</label>
                    <input id="contact_label" type="text" name="contact_label" value="{{ old('contact_label', optional($client->doctorTemplateSetting)->contact_label ?? 'Contact and Location') }}">
                </div>
                <div class="form-group">
                    <label for="contact_heading">Contact Heading</label>
                    <input id="contact_heading" type="text" name="contact_heading" value="{{ old('contact_heading', optional($client->doctorTemplateSetting)->contact_heading ?? 'Visit the Clinic') }}">
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Appointment Section Content</h2>
            <p style="color:#666; margin-bottom: 14px;">Manage booking titles and helper text separately for the 2-step appointment form.</p>

            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px;">
                <div class="form-group">
                    <label for="appointment_label">Appointment Label</label>
                    <input id="appointment_label" type="text" name="appointment_label" value="{{ old('appointment_label', optional($client->doctorTemplateSetting)->appointment_label ?? 'Book Appointment') }}">
                </div>
                <div class="form-group">
                    <label for="appointment_heading">Appointment Heading</label>
                    <input id="appointment_heading" type="text" name="appointment_heading" value="{{ old('appointment_heading', optional($client->doctorTemplateSetting)->appointment_heading ?? 'Priority Appointment Desk') }}">
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="appointment_description">Appointment Description</label>
                    <textarea id="appointment_description" name="appointment_description" rows="3">{{ old('appointment_description', optional($client->doctorTemplateSetting)->appointment_description ?? 'Submit your details, then choose an available time slot for your selected date. The clinic team will confirm your appointment.') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="appointment_point_1">Point 1</label>
                    <input id="appointment_point_1" type="text" name="appointment_point_1" value="{{ old('appointment_point_1', optional($client->doctorTemplateSetting)->appointment_point_1 ?? 'Fast response and confirmation.') }}">
                </div>
                <div class="form-group">
                    <label for="appointment_point_2">Point 2</label>
                    <input id="appointment_point_2" type="text" name="appointment_point_2" value="{{ old('appointment_point_2', optional($client->doctorTemplateSetting)->appointment_point_2 ?? 'Guided pre-visit communication.') }}">
                </div>
                <div class="form-group">
                    <label for="appointment_point_3">Point 3</label>
                    <input id="appointment_point_3" type="text" name="appointment_point_3" value="{{ old('appointment_point_3', optional($client->doctorTemplateSetting)->appointment_point_3 ?? 'Only available slots are selectable.') }}">
                </div>
                <div class="form-group">
                    <label for="appointment_submit_text">Submit Button Text</label>
                    <input id="appointment_submit_text" type="text" name="appointment_submit_text" value="{{ old('appointment_submit_text', optional($client->doctorTemplateSetting)->appointment_submit_text ?? optional($client->clientSetting)->cta_text ?? 'Book Appointment') }}">
                </div>
            </div>
        </div>

        <div style="margin-top: 20px;">
            <button type="submit" class="button">Save Template Settings</button>
        </div>
    </form>
@endsection

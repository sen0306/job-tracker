<?php

use App\Models\JobApplication;
use Illuminate\Support\Carbon;

describe('index', function () {
    it('lists only applications with the selected status', function () {
        JobApplication::factory()->create(['company' => 'Acme', 'status' => 'Interview']);
        JobApplication::factory()->create(['company' => 'Globex', 'status' => 'Rejected']);

        $response = $this->get(route('applications.index', ['status' => 'Interview']));

        $response->assertOk()->assertSee('Acme')->assertDontSee('Globex');
    });

    it('ignores an unknown status and lists every application', function () {
        JobApplication::factory()->create(['company' => 'Acme', 'status' => 'Interview']);
        JobApplication::factory()->create(['company' => 'Globex', 'status' => 'Rejected']);

        $response = $this->get(route('applications.index', ['status' => 'Ghosted']));

        $response->assertOk()
            ->assertSee('Acme')
            ->assertSee('Globex')
            ->assertViewHas('status', null);
    });
});

describe('create', function () {
    it('selects Applied as the default status', function () {
        $response = $this->get(route('applications.create'));

        $response->assertOk()->assertSeeHtml('<option value="Applied" selected>');
    });
});

describe('store', function () {
    it('creates an application and returns to the list', function () {
        $response = $this->post(route('applications.store'), [
            'company' => 'Acme',
            'role' => 'Backend Developer',
            'status' => 'Applied',
        ]);

        $response->assertRedirect(route('applications.index'))->assertSessionHas('success', 'Application added!');
        $this->assertDatabaseHas('job_applications', [
            'company' => 'Acme',
            'role' => 'Backend Developer',
            'status' => 'Applied',
        ]);
    });

    it('rejects an application without company, role and status', function () {
        $response = $this->from(route('applications.create'))->post(route('applications.store'), []);

        $response->assertRedirect(route('applications.create'))->assertInvalid([
            'company' => 'The company field is required.',
            'role' => 'The role field is required.',
            'status' => 'The status field is required.',
        ]);
        $this->assertDatabaseEmpty('job_applications');
    });

    it('accepts the Singapore date as today while UTC is still on the previous day', function () {
        $this->travelTo(Carbon::parse('2026-12-14 17:00:00', 'UTC'));

        $response = $this->post(route('applications.store'), [
            'company' => 'Acme',
            'role' => 'Backend Developer',
            'status' => 'Applied',
            'applied_at' => '2026-12-15',
        ]);

        $response->assertValid();
        $this->assertDatabaseHas('job_applications', ['company' => 'Acme']);
    });

    it('rejects an applied date in the future', function () {
        $this->travelTo(Carbon::parse('2026-12-14 17:00:00', 'UTC'));

        $response = $this->from(route('applications.create'))->post(route('applications.store'), [
            'company' => 'Acme',
            'role' => 'Backend Developer',
            'status' => 'Applied',
            'applied_at' => '2026-12-16',
        ]);

        $response->assertInvalid(['applied_at' => 'The applied date cannot be in the future.']);
        $this->assertDatabaseEmpty('job_applications');
    });

    it('shows the error message when an optional text field is too long', function (string $field, int $length, string $message) {
        $response = $this->from(route('applications.create'))
            ->followingRedirects()
            ->post(route('applications.store'), [
                'company' => 'Acme',
                'role' => 'Backend Developer',
                'status' => 'Applied',
                $field => str_repeat('a', $length),
            ]);

        $response->assertOk()->assertSee($message);
        $this->assertDatabaseEmpty('job_applications');
    })->with([
        'location over 255 characters' => ['location', 256, 'The location field must not be greater than 255 characters.'],
        'notes over 2000 characters' => ['notes', 2001, 'The notes field must not be greater than 2000 characters.'],
    ]);

    it('rejects a job URL that is not a web link', function () {
        $response = $this->from(route('applications.create'))->post(route('applications.store'), [
            'company' => 'Acme',
            'role' => 'Backend Developer',
            'status' => 'Applied',
            'job_url' => 'javascript:alert(1)',
        ]);

        $response->assertRedirect(route('applications.create'))->assertInvalid(['job_url']);
        $this->assertDatabaseEmpty('job_applications');
    });
});

describe('show', function () {
    it('renders the notes and a link to the job posting', function () {
        $application = JobApplication::factory()->create([
            'job_url' => 'https://acme.test/jobs/1',
            'notes' => 'Spoke to the hiring manager.',
        ]);

        $response = $this->get(route('applications.show', $application));

        $response->assertOk()
            ->assertSeeHtml('href="https://acme.test/jobs/1"')
            ->assertSeeHtml('>acme.test ↗</a>')
            ->assertSee('Spoke to the hiring manager.');
    });

    it('escapes HTML in the notes', function () {
        $application = JobApplication::factory()->create(['notes' => '<script>alert(1)</script>']);

        $response = $this->get(route('applications.show', $application));

        $response->assertOk()
            ->assertDontSeeHtml('<script>alert(1)</script>')
            ->assertSee('<script>alert(1)</script>');
    });
});

describe('edit', function () {
    it('prefills the form with the saved application', function () {
        $application = JobApplication::factory()->create([
            'company' => 'Acme',
            'role' => 'Backend Developer',
            'status' => 'Interview',
            'location' => 'Berlin',
            'job_url' => 'https://acme.test/jobs/1',
            'applied_at' => '2026-03-01',
            'notes' => 'Spoke to the hiring manager.',
        ]);

        $response = $this->get(route('applications.edit', $application));

        $response->assertOk()
            ->assertSeeHtml('name="company" value="Acme"')
            ->assertSeeHtml('name="role" value="Backend Developer"')
            ->assertSeeHtml('<option value="Interview" selected>')
            ->assertSeeHtml('name="location" value="Berlin"')
            ->assertSeeHtml('name="job_url" value="https://acme.test/jobs/1"')
            ->assertSeeHtml('name="applied_at" value="2026-03-01"')
            ->assertSeeHtml('>Spoke to the hiring manager.</textarea>');
    });
});

describe('update', function () {
    it('saves the changes and returns to the application', function () {
        $application = JobApplication::factory()->create(['status' => 'Applied']);

        $response = $this->put(route('applications.update', $application), [
            'company' => 'Acme',
            'role' => 'Backend Developer',
            'status' => 'Offer',
        ]);

        $response->assertRedirect(route('applications.show', $application))->assertSessionHas('success', 'Application updated!');
        expect($application->fresh())
            ->company->toBe('Acme')
            ->role->toBe('Backend Developer')
            ->status->toBe('Offer');
    });
});

describe('destroy', function () {
    it('deletes the application and returns to the list', function () {
        $application = JobApplication::factory()->create();

        $response = $this->delete(route('applications.destroy', $application));

        $response->assertRedirect(route('applications.index'))->assertSessionHas('success', 'Application deleted.');
        $this->assertModelMissing($application);
    });
});

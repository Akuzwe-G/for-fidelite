<?php

namespace Tests\Feature;

use Tests\TestCase;

class BirthdayTest extends TestCase
{
    public function test_birthday_page_renders_personal_content_and_local_media(): void
    {
        $this->withoutVite();
        $this->get('/')
            ->assertOk()
            ->assertSee('Fidelite Mbabazi Benegusenga')
            ->assertSee('noindex, nofollow, noarchive')
            ->assertSee('birthday/images/hero/pretty-in-white.png')
            ->assertSee('birthday/videos/professional-interns.mp4')
            ->assertSee('To my beautiful girl,')
            ->assertDontSee('giseleakmigisha@gmail.com');
    }

    public function test_missing_media_and_disabled_features_have_no_broken_references(): void
    {
        $this->withoutVite();
        config()->set('birthday.galleries.hero', [['file' => 'missing-photo.jpg', 'caption' => 'Missing']]);
        config()->set('birthday.videos', [['file' => 'missing-video.mp4', 'caption' => 'Missing']]);
        config()->set('birthday.music', 'missing-song.mp3');
        config()->set('birthday.features.letter', false);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('missing-photo.jpg')
            ->assertDontSee('missing-video.mp4')
            ->assertDontSee('missing-song.mp3')
            ->assertDontSee('id="letter"', false)
            ->assertDontSee('id="background-music"', false);
    }
}

<?php

namespace Database\Seeders;

use App\Enums\BlogStatus;
use App\Models\About;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with current production data.
     */
    public function run(): void
    {
        // ── User ────────────────────────────────────────────────────────────
        $user = User::updateOrCreate(
            ['email' => 'pritamtripathy@gmail.com'],
            [
                'name'               => 'Pritam Tripathy',
                'password'           => Hash::make('12345678'),
                'email_verified_at'  => now(),
            ]
        );

        // ── Tags ─────────────────────────────────────────────────────────────
        $tagCareerGrowth       = Tag::firstOrCreate(['name' => 'CareerGrowth']);
        $tagCareerDevelopment  = Tag::firstOrCreate(['name' => 'CareerDevelopment']);
        $tagProfessionalGrowth = Tag::firstOrCreate(['name' => 'ProfessionalGrowth']);
        $tagCareerManagement   = Tag::firstOrCreate(['name' => 'CareerManagement']);

        // ── Posts ─────────────────────────────────────────────────────────────

        // Post 1 — Draft test post
        $post1 = Post::updateOrCreate(
            ['slug' => 'test'],
            [
                'title'      => 'TEST',
                'excerpt'    => 'test',
                'content'    => '<p>test content</p>',
                'image'      => 'post_images/01KSSZKK87DD0W8ZASPMB97BZQ.jpeg',
                'status'     => BlogStatus::DRAFT,
                'is_published' => false,
                'published_at' => null,
            ]
        );
        $post1->tags()->sync([$tagCareerGrowth->id]);

        // Post 2 — Published article
        $post2 = Post::updateOrCreate(
            ['slug' => 'building-careers-not-just-jobs'],
            [
                'title'   => 'Building Careers, Not Just Jobs',
                'excerpt' => 'Career success today is not just about finding opportunities — it is about continuous learning, adaptability, and purposeful growth.' . "\n\n" .
                             'A meaningful career is built through clarity, consistency, and the willingness to evolve with changing times.' . "\n\n" .
                             'Well articulated by Pritam Tripathy.',
                'content' => <<<'HTML'
<h3>By Pritam Tripathy</h3><p>In today's fast-changing professional world, a successful career is no longer defined by simply landing a job. It is about continuous growth, adaptability, skill development, and finding purpose in what we do. As a Career Manager, I strongly believe that guiding individuals toward the right career path is not just about matching resumes with job descriptions — it is about understanding aspirations, strengths, and long-term goals.</p><h2>The Changing Nature of Careers</h2><p>A decade ago, career paths were relatively straightforward. People often stayed in the same industry or organization for years. Today, technology, globalization, and evolving business demands have completely transformed the workplace. Professionals are expected to constantly upskill, embrace change, and stay competitive.</p><p>This shift has made career guidance more important than ever. Many talented individuals struggle not because they lack potential, but because they lack clarity, direction, or confidence.</p><h2>The Role of a Career Manager</h2><p>A Career Manager acts as a mentor, strategist, and support system for professionals at different stages of their journey. The role goes beyond recruitment or placement. It involves:</p><ul><li><p>Identifying individual strengths and career interests</p></li><li><p>Guiding professionals on skill enhancement</p></li><li><p>Helping candidates prepare for interviews and workplace challenges</p></li><li><p>Creating long-term career development plans</p></li><li><p>Supporting career transitions and growth opportunities</p></li></ul><p>The ultimate goal is to help individuals build sustainable and fulfilling careers.</p><h2>Skills Matter More Than Ever</h2><p>In the modern workplace, technical knowledge alone is not enough. Employers increasingly value communication, adaptability, leadership, teamwork, and problem-solving abilities.</p><p>Professionals who continuously learn and evolve are the ones who stay ahead. Whether it is learning a new technology, improving communication skills, or understanding industry trends, consistent improvement creates long-term success.</p><h2>Career Growth Requires Clarity</h2><p>One common mistake many professionals make is chasing opportunities without understanding their own career goals. Salary and designation are important, but job satisfaction, growth potential, and work-life balance matter equally.</p><p>A clear career roadmap helps individuals make better decisions. Instead of reacting to opportunities randomly, they can move strategically toward meaningful growth.</p><h2>Advice for Young Professionals</h2><p>For those starting their careers, my advice is simple:</p><ol start="1"><li><p>Never stop learning</p></li><li><p>Build strong professional relationships</p></li><li><p>Focus on both technical and soft skills</p></li><li><p>Be open to feedback and improvement</p></li><li><p>Stay patient and consistent</p></li></ol><p>Success rarely happens overnight. Careers are built through discipline, persistence, and continuous self-development.</p><h2>Final Thoughts</h2><p>Every professional journey is unique. There is no single formula for success, but there is always value in having the right guidance, mindset, and willingness to grow.</p><p>As Career Managers, we have the responsibility to inspire confidence, create opportunities, and help individuals unlock their true potential. At the end of the day, our work is not just about careers — it is about helping people create better futures for themselves.</p><p>— <em>Pritam Tripathy</em></p>
HTML,
                'image'        => 'post_images/01KSSZR7FJR27880K3JTJ26R6K.webp',
                'status'       => BlogStatus::PUBLISHED,
                'is_published' => true,
                'published_at' => '2026-05-29 13:49:05',
            ]
        );
        $post2->tags()->sync([
            $tagCareerGrowth->id,
            $tagCareerDevelopment->id,
            $tagProfessionalGrowth->id,
            $tagCareerManagement->id,
        ]);

        // ── About / Portfolio ─────────────────────────────────────────────────
        About::updateOrCreate(
            ['email' => 'pritamtripathy@gmail.com'],
            [
                'name'       => 'Pritam Tripath',
                'profession' => 'Carrer Manager',
                'bio'        => '<p>As an accomplished Software Quality Analyst Lead with over a decade of experience, I excel in maintaining the highest quality standards across diverse E-Commerce applications. My expertise encompasses Manual Testing, System Integration Testing (SIT), Security Testing, API Testing, and Performance Testing. I hold a Bachelor of Technology degree in Computer Software Engineering, which enhances my technical capabilities.  Throughout my career, I have been involved in projects from inception to ongoing live support, showcasing my ability to manage complex requirements and deliver projects with zero defects. My dual role as a Senior Quality Assurance Analyst and Business Analyst at OSF Digital has refined my skills in both quality assurance and client requirement management.  I have successfully provided on-site client support in the UAE, strengthening client relationships and ensuring project success. My leadership includes mentoring peers and juniors, fostering a collaborative and positive work environment. I am dedicated to delivering exceptional quality and innovative problem-solving, consistently surpassing client expectations.</p>',
                'image'      => 'profile/01KSSZ7F0M6NN7XVXHF06NY658.jpg',
                'phone'      => '9035901370',
                'social_links' => [
                    ['platform' => 'Linkedin', 'url' => 'https://www.linkedin.com/in/pritam-tripathy'],
                ],
                'order'     => 0,
                'is_active' => true,
            ]
        );
    }
}

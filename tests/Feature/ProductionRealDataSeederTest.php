<?php

namespace Tests\Feature;

use App\Models\Collaboration;
use App\Models\CommunityService;
use App\Models\CommunityServiceOutput;
use App\Models\Document;
use App\Models\GrantScheme;
use App\Models\OrganizationMember;
use App\Models\Output;
use App\Models\Post;
use App\Models\Prodi;
use App\Models\Proposal;
use App\Models\Research;
use App\Models\ReviewRubricCriterion;
use App\Models\User;
use Database\Seeders\ProductionRealDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionRealDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_real_data_seeder_loads_only_real_imported_data_and_zero_dummy_records(): void
    {
        $this->seed(ProductionRealDataSeeder::class);

        $this->assertSame(3, Prodi::count());
        $this->assertSame(44, User::count());

        foreach (ProductionRealDataSeeder::DUMMY_EMAILS as $dummyEmail) {
            $this->assertDatabaseMissing('users', ['email' => $dummyEmail]);
        }

        $this->assertDatabaseHas('users', ['email' => 'admin@pktj.ac.id']);

        $this->assertSame(56, Research::count());
        // 184 dari outputs_2025_data.json + 3 dari outputs_published_master_data.json
        $this->assertSame(187, Output::count());
        $this->assertSame(74, CommunityService::count());
        $this->assertSame(33, CommunityServiceOutput::count());

        $this->assertSame(7, GrantScheme::count());
        $this->assertSame(33, ReviewRubricCriterion::count());

        $this->assertSame(0, Proposal::count());
        $this->assertSame(0, Collaboration::count());
        $this->assertSame(0, OrganizationMember::count());
        $this->assertSame(0, Post::count());
        $this->assertSame(0, Document::count());
    }
}

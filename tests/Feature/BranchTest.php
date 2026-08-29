<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BranchTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_can_view_branches_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.branches.index'));
        $response->assertStatus(200);
        $response->assertSee('শাখা ও ক্যাম্পাস ব্যবস্থাপনা');
    }

    public function test_admin_can_create_branch_with_image(): void
    {
        Storage::fake('public');

        $image = UploadedFile::fake()->image('campus.jpg', 800, 600);

        $response = $this->actingAs($this->admin)->post(route('admin.branches.store'), [
            'name' => 'নোয়াখালী সরকারি কলেজ শাখা',
            'name_en' => 'Noakhali Govt College Branch',
            'slug' => 'noakhali-govt-college',
            'institution_type' => 'college',
            'location' => 'মাইজদী, নোয়াখালী',
            'location_en' => 'Maijdee, Noakhali',
            'description' => 'এটি নোয়াখালী সরকারি কলেজ শাখার বিস্তারিত বিবরণ ও ইতিহাস।',
            'description_en' => 'Detailed history and activities of Noakhali Govt College branch.',
            'cover_image' => $image,
            'contact_person_name' => 'আব্দুর রহমান',
            'contact_phone' => '01811111111',
            'contact_email' => 'ngc@example.com',
            'display_order' => 1,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.branches.index'));
        $this->assertDatabaseHas('branches', [
            'name' => 'নোয়াখালী সরকারি কলেজ শাখা',
            'slug' => 'noakhali-govt-college',
            'institution_type' => 'college',
            'is_active' => true,
        ]);

        $branch = Branch::where('slug', 'noakhali-govt-college')->first();
        $this->assertNotNull($branch);
        Storage::disk('public')->assertExists($branch->cover_image);
    }

    public function test_admin_can_edit_branch(): void
    {
        $branch = Branch::create([
            'name' => 'চৌমুহনী সরকারি এস এ কলেজ শাখা',
            'slug' => 'chaumuhani-sa-college',
            'institution_type' => 'college',
            'description' => 'প্রাথমিক বিবরণ',
            'display_order' => 2,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.branches.update', $branch), [
            'name' => 'চৌমুহনী সরকারি এস এ কলেজ শাখা (আপডেট)',
            'slug' => 'chaumuhani-sa-college-updated',
            'institution_type' => 'college',
            'description' => 'আপডেটকৃত বিস্তারিত বিবরণ।',
            'display_order' => 3,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.branches.index'));
        $this->assertDatabaseHas('branches', [
            'id' => $branch->id,
            'name' => 'চৌমুহনী সরকারি এস এ কলেজ শাখা (আপডেট)',
            'slug' => 'chaumuhani-sa-college-updated',
        ]);
    }

    public function test_admin_can_toggle_branch_status(): void
    {
        $branch = Branch::create([
            'name' => 'কবিরহাট সরকারি কলেজ শাখা',
            'slug' => 'kabirhat-govt-college',
            'institution_type' => 'college',
            'description' => 'বিবরণ',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.branches.toggle', $branch));
        $response->assertRedirect();
        $this->assertFalse($branch->fresh()->is_active);

        $response = $this->actingAs($this->admin)->patch(route('admin.branches.toggle', $branch));
        $response->assertRedirect();
        $this->assertTrue($branch->fresh()->is_active);
    }

    public function test_admin_can_delete_branch(): void
    {
        $branch = Branch::create([
            'name' => 'মুছে ফেলার শাখা',
            'slug' => 'delete-me',
            'institution_type' => 'other',
            'description' => 'বিবরণ',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.branches.destroy', $branch));
        $response->assertRedirect(route('admin.branches.index'));
        $this->assertDatabaseMissing('branches', ['id' => $branch->id]);
    }

    public function test_public_can_view_active_branches_list(): void
    {
        Branch::create([
            'name' => 'নোয়াখালী বিজ্ঞান ও প্রযুক্তি বিশ্ববিদ্যালয় শাখা',
            'name_en' => 'NSTU Branch',
            'slug' => 'nstu-branch',
            'institution_type' => 'university',
            'location' => 'সোনাপুর, নোয়াখালী',
            'description' => 'নোবিপ্রবি ক্যাম্পাসের সক্রিয় ছাত্রসংগঠন।',
            'is_active' => true,
            'display_order' => 1,
        ]);

        Branch::create([
            'name' => 'বেগমগঞ্জ উপজেলা শাখা',
            'name_en' => 'Begumganj Upazila Branch',
            'slug' => 'begumganj-upazila-branch',
            'institution_type' => 'upazila',
            'location' => 'চৌমুহনী, নোয়াখালী',
            'description' => 'বেগমগঞ্জ উপজেলার সার্বিক ছাত্র কার্যক্রম।',
            'is_active' => true,
            'display_order' => 2,
        ]);

        $response = $this->get(route('branches.index'));
        $response->assertStatus(200);
        $response->assertSee('আমাদের শাখাসমূহ');
        $response->assertSee('নোয়াখালী বিজ্ঞান ও প্রযুক্তি বিশ্ববিদ্যালয় শাখা');
        $response->assertSee('বিশ্ববিদ্যালয় শাখা');
        $response->assertSee('বেগমগঞ্জ উপজেলা শাখা');
        $response->assertSee('উপজেলা ও থানা শাখা');
    }

    public function test_public_can_view_branch_detail(): void
    {
        $branch = Branch::create([
            'name' => 'সোনাপুর ডিগ্রি কলেজ শাখা',
            'name_en' => 'Sonapur Degree College Branch',
            'slug' => 'sonapur-degree-college',
            'institution_type' => 'college',
            'location' => 'সোনাপুর',
            'description' => 'সোনাপুর ডিগ্রি কলেজের দীর্ঘ গৌরবোজ্জ্বল ইতিহাস ও বর্তমান শিক্ষা কার্যক্রম।',
            'contact_person_name' => 'মাহমুদুল হাসান',
            'contact_phone' => '01700000000',
            'is_active' => true,
        ]);

        $response = $this->get(route('branches.show', $branch->slug));
        $response->assertStatus(200);
        $response->assertSee('সোনাপুর ডিগ্রি কলেজ শাখা');
        $response->assertSee('সোনাপুর ডিগ্রি কলেজের দীর্ঘ গৌরবোজ্জ্বল ইতিহাস');
        $response->assertSee('মাহমুদুল হাসান');
        $response->assertSee('01700000000');
    }

    public function test_inactive_branch_is_hidden_from_public_list_and_detail_404s(): void
    {
        $inactive = Branch::create([
            'name' => 'লুকানো শাখা',
            'slug' => 'hidden-branch',
            'institution_type' => 'college',
            'description' => 'লুকানো বিবরণ',
            'is_active' => false,
        ]);

        $response = $this->get(route('branches.index'));
        $response->assertStatus(200);
        $response->assertDontSee('লুকানো শাখা');

        $detailResponse = $this->get(route('branches.show', $inactive->slug));
        $detailResponse->assertStatus(404);
    }

    public function test_navigation_menu_contains_branches_link(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee(route('branches.index'));
    }
}

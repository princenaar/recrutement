<?php

use App\Filament\Resources\Campaigns\Pages\EditCampaign;
use App\Filament\Resources\Campaigns\Pages\ListCampaigns;
use App\Filament\Resources\Campaigns\RelationManagers\PositionsRelationManager;
use App\Filament\Resources\CommunicationApplications\Pages\ListCommunicationApplications;
use App\Filament\Resources\InvitationTokens\Pages\ListInvitationTokens;
use App\Filament\Widgets\TopCampaignsWidget;
use App\Models\Campaign;
use App\Models\CommunicationApplication;
use App\Models\InvitationToken;
use App\Models\Position;
use App\Models\User;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('exports only the requested table rows in the chosen format', function (string $component, string $format) {
    $disk = Storage::fake('private');
    $this->actingAs(User::factory()->create());
    $campaign = Campaign::factory()->create(['title' => 'Santé publique']);
    Campaign::factory()->count(5)->create(['title' => 'Autre']);
    Position::factory()->create(['campaign_id' => $campaign->id, 'title' => 'Médecin']);
    Position::factory()->create();
    $token = InvitationToken::factory()->create(['campaign_id' => $campaign->id]);
    CommunicationApplication::factory()->create(['first_name' => 'André']);
    $table = Livewire::test($component, $component === PositionsRelationManager::class
        ? ['ownerRecord' => $campaign, 'pageClass' => EditCampaign::class] : []);
    if ($component === ListCampaigns::class) {
        $table->searchTable('Santé');
    }
    $table->mountTableAction('export')->setTableActionData(['format' => $format])
        ->callMountedTableAction()->assertHasNoTableActionErrors();
    $export = Export::sole();
    expect($export->file_disk)->toBe('private')
        ->and($export->successful_rows)->toEqual($component === TopCampaignsWidget::class ? 5 : 1);
    $dir = $export->getFileDirectory();
    $xlsx = $dir.'/'.$export->file_name.'.xlsx';
    expect($disk->exists($xlsx))->toBe($format === 'xlsx');
    $csv = collect($disk->files($dir))->filter(fn (string $file): bool => str_ends_with($file, '.csv'))
        ->map(fn (string $file): string => $disk->get($file))->implode('');
    expect($csv)->not->toContain($token->token)->not->toContain('cv.pdf')
        ->toContain(match ($component) {
            PositionsRelationManager::class => 'Médecin',
            ListCommunicationApplications::class => 'André',
            TopCampaignsWidget::class => 'Autre',
            default => 'Santé publique',
        });
})->with([ListCampaigns::class, PositionsRelationManager::class, ListCommunicationApplications::class, ListInvitationTokens::class, TopCampaignsWidget::class])->with(['csv', 'xlsx']);

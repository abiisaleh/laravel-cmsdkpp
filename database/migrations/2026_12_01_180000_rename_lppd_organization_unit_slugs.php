<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameUnit('ketersediaan-kerawanan-pangan', 'ketersediaan-distribusi-pangan');
        $this->renameUnit('uptd-balai-pembenihan', 'uptd-balai-perbenihan');
    }

    public function down(): void
    {
        $this->renameUnit('ketersediaan-distribusi-pangan', 'ketersediaan-kerawanan-pangan');
        $this->renameUnit('uptd-balai-perbenihan', 'uptd-balai-pembenihan');
    }

    private function renameUnit(string $from, string $to): void
    {
        $sourceId = DB::table('organization_units')->where('slug', $from)->value('id');

        if ($sourceId === null) {
            return;
        }

        $destinationId = DB::table('organization_units')->where('slug', $to)->value('id');

        if ($destinationId === null) {
            DB::table('organization_units')->where('id', $sourceId)->update(['slug' => $to]);

            return;
        }

        DB::table('organization_positions')
            ->where('organization_unit_id', $sourceId)
            ->update(['organization_unit_id' => $destinationId]);

        DB::table('organization_units')
            ->where('parent_id', $sourceId)
            ->update(['parent_id' => $destinationId]);

        DB::table('organization_units')->where('id', $sourceId)->delete();
    }
};

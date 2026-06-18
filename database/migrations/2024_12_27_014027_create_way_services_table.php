    <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {                //الخدمات التي تقدمها الجهات أو المؤسسات
        Schema::create('way_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('price');
            $table->boolean('status')->default(1);
            $table->foreignId('way_service_category_id')
                ->constrained('way_service_categories')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();

            $table->timestamps();
        });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('way_services');
    }
};

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class GenerateMigrations extends Command
{
    protected $signature = 'generate:migrations';
    protected $description = 'Generate migration files for each model based on its $fillable properties';

    public function handle()
    {
        $modelPath = app_path('Models');
        $files = File::files($modelPath);
        $timestamp = now()->format('Y_m_d_His');
        $counter = 0;

        foreach ($files as $file) {
            $className = $file->getBasename('.php');
            $modelFullClass = "App\\Models\\{$className}";
            if (!class_exists($modelFullClass)) {
                // attempt to include the file manually
                require_once $file->getRealPath();
            }
            if (!class_exists($modelFullClass)) {
                $this->warn("Skipping {$className}: class not found");
                continue;
            }
            $model = new $modelFullClass();
            $table = property_exists($model, 'table') ? $model->getTable() : Str::snake(Str::pluralStudly($className));
            $fillable = $model->getFillable();
            $casts = property_exists($model, 'casts') && is_array($model->casts) ? $model->casts : [];
            $softDeletes = in_array('Illuminate\\Database\\Eloquent\\SoftDeletes', class_uses_recursive($modelFullClass));

            $migrationName = "create_{$table}_table";
            $migrationClass = 'Create' . Str::studly($table) . 'Table';
            $filename = $timestamp . '_' . $migrationName . '.php';
            $filepath = database_path('migrations/' . $filename);

            $upBody = "\n            Schema::create('{$table}', function (Blueprint \$table) {\n                \$table->bigIncrements('id');\n";
            // generate columns from fillable
            foreach ($fillable as $field) {
                $column = $this->guessColumnType($field, $casts);
                $upBody .= "                {$column};\n";
            }
            $upBody .= "                \$table->timestamps();\n";
            if ($softDeletes) {
                $upBody .= "                \$table->softDeletes();\n";
            }
            $upBody .= "            });";

            $migrationContent = "<?php\n\nuse Illuminate\Database\Migrations\Migration;\nuse Illuminate\Database\Schema\Blueprint;\nuse Illuminate\Support\Facades\Schema;\n\nreturn new class extends Migration {\n    public function up(): void\n    {" . $upBody . "\n    }\n\n    public function down(): void\n    {\n        Schema::dropIfExists('{$table}');\n    }\n};\n";

            File::put($filepath, $migrationContent);
            $this->info("Created migration: {$filename}");
            $counter++;
            // increment timestamp for next file to avoid duplicate names
            $timestamp = now()->addSecond()->format('Y_m_d_His');
        }

        $this->info("Generated {$counter} migration(s).");
        return 0;
    }

    /**
     * Guess column definition based on field name and casts.
     */
    protected function guessColumnType(string $field, ?array $casts = []): string
    {
        // If field ends with _id, assume unsignedBigInteger
        if (Str::endsWith($field, '_id')) {
            return "\$table->unsignedBigInteger('{$field}')";
        }
        // If there is a cast defined, use it
        if (isset($casts[$field])) {
            $type = $casts[$field];
            switch ($type) {
                case 'integer':
                    return "\$table->integer('{$field}')";
                case 'boolean':
                    return "\$table->boolean('{$field}')";
                case 'datetime':
                    return "\$table->dateTime('{$field}')";
                case 'date':
                    return "\$table->date('{$field}')";
                case 'float':
                case 'double':
                    return "\$table->double('{$field}')";
                case 'array':
                case 'json':
                    return "\$table->json('{$field}')";
                case 'text':
                    return "\$table->text('{$field}')";
                default:
                    return "\$table->string('{$field}')";
            }
        }
        // Heuristics based on field name
        if (Str::contains($field, 'description') || Str::contains($field, 'content') || Str::contains($field, 'note')) {
            return "\$table->text('{$field}')";
        }
        // Default to string
        return "\$table->string('{$field}')";
    }
}

# Laravel Creator Updater

A simple Laravel package to automatically set `created_by` and `updated_by` fields on your Eloquent models. This package uses model events to automatically populate these fields with the ID of the currently authenticated user, ensuring data integrity and simplifying your codebase.

### Features

* **Zero Configuration:** Just use the trait on your model, and it works.
* **Automatic Population:** Automatically sets `created_by` on creation and `updated_by` on updates.
* **Clean Code:** Eliminates repetitive code for managing these fields across your application.
* **Security:** Uses authenticated user ID from Laravel's Auth facade, preventing direct manipulation of these fields.

---

### Installation

You can install the package via Composer.

```bash
composer require watcharakon-p/laravel-creator-updater
```

---

### Requirements
- PHP: ^8.1
- Laravel: 10.x or 11.x (illuminate/database ^10.0 | ^11.0)

### Usage
1. **Prepare Your Database Table**
First, you need to add `created_by` and `updated_by` columns to your database table. A good practice is to create a new migration for this.

```bash
php artisan make:migration add_creator_and_updater_to_posts_table --table=posts
```

Inside your migration file, add the following columns and foreign key constraints.

```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            // Add foreign key constraints if you want to
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);
            $table->dropColumn(['created_by', 'updated_by']);
        });
    }
};
```

Run the migration:

```bash
php artisan migrate
```


2. **Use the Trait in Your Model**

Import and use the `HasCreatorAndUpdater` trait in any Eloquent model you want to track the creator and updater for.

```php
// app/Models/Post.php

namespace App\Models;

use WatcharakonP\LaravelCreatorUpdater\HasCreatorAndUpdater;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasCreatorAndUpdater;

    // ...
}
```

you can access the creator and updater like this:

```php
$post = Post::find(1);

// Get the name of the user who created the post
$creatorName = $post->creator->name;

// Get the name of the user who last updated the post
$updaterName = $post->updater->name;
```

---

### How It Works
The `HasCreatorAndUpdater` trait leverages Laravel's Eloquent model events.
- The `creating` event is used to automatically set the `created_by` field with `Auth::id()` before a new model is saved to the database.

- The `updating` event is used to set the `updated_by` field with `Auth::id()` every time an existing model is modified.

This ensures that the correct user ID is always associated with the model's creation and last update without any extra boilerplate code from your side.

---

### Recommendations & Tips

- **Service Provider Auto-Discovery**
  - No manual registration required. The package provides `WatcharakonP\LaravelCreatorUpdater\LaravelCreatorUpdaterServiceProvider` and is auto-discovered by Laravel.

- **Mass Assignment Guidance**
  - To prevent clients from manually setting `created_by`/`updated_by`, consider guarding them on your model:
    ```php
    // app/Models/Post.php
    protected $guarded = ['created_by', 'updated_by'];
    // OR, if using $fillable, do not include these fields
    // protected $fillable = [...];
    ```
  - The trait respects manual overrides (it checks `isDirty()`), but guarding is recommended for security.

- **Unauthenticated Contexts (Queues, CLI, Seeders)**
  - When `Auth::check()` is false, the trait will NOT set the fields. If you need values in such contexts, set them explicitly:
    ```php
    $post->forceFill([
        'created_by' => $userId,
        'updated_by' => $userId,
    ])->save();
    ```

- **Testing Tips**
  - In feature tests, use `actingAs()` to ensure the fields are populated:
    ```php
    $user = User::factory()->create();
    $this->actingAs($user);
    $post = Post::factory()->create();
    expect($post->created_by)->toBe($user->id);
    ```

- **Foreign Keys & Indexes**
  - Foreign key constraints are optional but recommended. Add indexes for performance if you frequently query by these columns:
    ```php
    $table->index('created_by');
    $table->index('updated_by');
    ```

- **User Model Location**
  - This package expects your User model to be `App\Models\User`. If your User model lives elsewhere, ensure a class exists at that path or adjust accordingly in your application.

- **Multiple Guards / APIs**
  - The package uses `Auth::id()` and respects the currently active/default guard. Ensure your guard is properly set for the request lifecycle (e.g., API tokens via Sanctum/Passport).

---

### Troubleshooting / FAQ

- **created_by/updated_by เป็น null**
  - มักเกิดขึ้นเมื่อไม่มีผู้ใช้ที่ authenticate (`Auth::check()` เป็น false) เช่นในงาน queue/CLI/seeders ให้ตั้งค่าเองด้วย `forceFill()` ตามตัวอย่างด้านบน

- **ค่าถูก override โดยผู้ใช้**
  - ป้องกันด้วย `$guarded = ['created_by', 'updated_by']` หรืออย่าใส่สองฟิลด์นี้ใน `$fillable`

- **Trait ไม่ถูกเรียกใช้งาน**
  - ตรวจสอบว่าโมเดลของคุณ `use HasCreatorAndUpdater;` และไฟล์ namespace ถูกต้อง

- **ความเข้ากันได้ของเวอร์ชัน Laravel/PHP**
  - รองรับ PHP ^8.1 และ Laravel 10.x/11.x ตามที่ระบุใน `composer.json`

---

### Contributing

Feel free to open an issue or submit a pull request on the GitHub repository.

---

### License

This package is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

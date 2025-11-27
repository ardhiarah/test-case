# Studi Kasus Laravel + PHP (Middle–Senior)

## 1. Eloquent Relationship & Query Optimization

Soal:

-   Tabel: `users`, `posts`, `comments`
-   Relasi: User `hasMany` Post, Post `hasMany` Comment
-   Buat: definisi model dan relasi; query untuk mengambil semua user yang:
    -   minimal punya 5 post published (`status = 'published'`)
    -   total komentar di semua post-nya minimal 20
    -   sorting berdasarkan total komentar terbanyak

Model & relasi:

```php
// app/Models/User.php
function posts() { return $this->hasMany(Post::class); }

// app/Models/Post.php
function user() { return $this->belongsTo(User::class); }
function comments() { return $this->hasMany(Comment::class); }

// app/Models/Comment.php
function post() { return $this->belongsTo(Post::class); }
```

Query (withCount + whereHas):

```php
User::withCount(['posts as published_posts_count' => function($q) {
    $q->where('status', 'published');
}])
->withCount(['posts as comments_count' => function($q) {
    $q->where('status', 'published')
      ->join('comments', 'comments.post_id', '=', 'posts.id');
}])
->having('published_posts_count', '>=', 5)
->having('comments_count', '>=', 20)
->orderByDesc('comments_count')
->get();
```

Variasi lain: buat subquery atau gunakan relasi ke `comments` lewat `hasManyThrough` jika struktur cocok.

Poin penilaian:

-   Paham relasi `hasMany` / `belongsTo`
-   Paham `whereHas` / `withCount` / `join`
-   Tahu cara filter dengan `having` setelah agregasi

## 2. Route Group, Middleware, dan Policy

Soal:

-   Fitur manajemen artikel
-   Route untuk admin: prefix `/admin`, hanya role `admin`
-   Hanya owner atau admin yang boleh update/delete article

Diminta:

-   Definisi route group
-   Middleware sederhana untuk cek role
-   Policy untuk Article (update & delete)

Jawaban:

Route group:

```php
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('articles', Admin\ArticleController::class);
    });
```

Middleware role:

```php
// php artisan make:middleware CheckRole
public function handle($request, Closure $next, ...$roles)
{
    if (!auth()->check() || !in_array(auth()->user()->role, $roles, true)) abort(403);
    return $next($request);
}
```

Policy Article:

```php
// php artisan make:policy ArticlePolicy --model=Article
public function update(User $user, Article $article) {
    return $user->id === $article->user_id || $user->role === 'admin';
}

public function delete(User $user, Article $article) {
    return $user->id === $article->user_id || $user->role === 'admin';
}
```

Poin penilaian:

-   Paham route groups, middleware, policy/authorization
-   Paham `auth()` / Gate / policy mapping

## 3. Service & Repository Pattern + Unit Test

Soal:

-   Pisah business logic dari controller pakai Repository + Service
-   Entity: User, requirement: find by email, register user baru dengan validasi sederhana

Diminta:

-   Interface `UserRepository`
-   Implementasi `EloquentUserRepository`
-   `UserService` yang pakai repository
-   Contoh unit test untuk `UserService::register()`

Jawaban (struktur):

Interface:

```php
interface UserRepositoryInterface {
    public function findByEmail(string $email): ?User;
    public function create(array $data): User;
}
```

EloquentUserRepository:

```php
class EloquentUserRepository implements UserRepositoryInterface {
    public function findByEmail(string $email): ?User {
        return User::where('email', $email)->first();
    }
    public function create(array $data): User {
        return User::create($data);
    }
}
```

UserService:

```php
class UserService {
    public function __construct(private UserRepositoryInterface $users) {}

    public function register(array $data): User {
        if ($this->users->findByEmail($data['email'])) {
            throw new \DomainException('Email already taken');
        }
        $data['password'] = bcrypt($data['password']);
        return $this->users->create($data);
    }
}
```

Unit test (pola):

-   Mock repository
-   Case sukses: `findByEmail()` dipanggil dan return `null`; `create()` dipanggil sekali dengan data yang sudah di-hash
-   Case email duplicate: `findByEmail()` return User dummy; `expectException(DomainException)`

Poin penilaian:

-   Paham dependency injection
-   Paham unit test dengan mocking untuk isolasi service dari DB
-   Paham kapan pakai exception untuk business rule

## 4. Query Builder vs Eloquent Performance

Soal (konseptual + kode):

-   Jelaskan kapan lebih baik menggunakan Eloquent atau Query Builder (`DB::table`)
-   Contoh optimize query untuk list order dengan filter dinamis: status, date range, dan pencarian customer name

Jawaban singkat:

-   Eloquent: enak untuk relasi, readability tinggi, cocok untuk kebanyakan kasus CRUD dan bisnis logic
-   Query Builder: lebih ringan untuk query kompleks dengan agregasi besar, reporting, bulk update, atau saat tidak membutuhkan model

Contoh filter dinamis:

```php
$query = Order::query()->with('customer');
if ($status) $query->where('status', $status);
if ($from && $to) $query->whereBetween('created_at', [$from, $to]);
if ($keyword) {
    $query->whereHas('customer', function ($q) use ($keyword) {
        $q->where('name', 'like', "%{$keyword}%");
    });
}
$orders = $query->orderByDesc('created_at')->paginate(20);
```

Poin penilaian:

-   Paham perbedaan Eloquent vs Query Builder
-   Paham dynamic query dengan when/condition

## 5. Advanced: Job Queue & Event

Soal:

-   Fitur kirim email invoice setelah order dibuat
-   Requirement: jangan kirim email di request utama (harus async); jika job gagal 3x, simpan ke `failed_jobs`

Diminta:

-   Desain singkat (event, listener, job)
-   Contoh kode event + listener + job
-   Cara menjalankan worker dan menangani retry

Jawaban singkat:

-   Desain: Event `OrderCreated` (bawa instance Order), Listener `SendOrderInvoice` (dispatch job), Job `SendOrderInvoiceJob` (`implements ShouldQueue`)
-   Kode inti: event di-fire saat order sukses dibuat; listener `handle(OrderCreated $event)` → `dispatch(new SendOrderInvoiceJob($event->order))`; job punya `public $tries = 3`, di `handle()`: generate PDF, kirim email
-   Worker: `php artisan queue:work`
-   Failed jobs: set `QUEUE_CONNECTION=database` di `.env`; lihat `php artisan queue:failed`; retry `php artisan queue:retry`

Poin penilaian:

-   Paham event/listener/job queue di Laravel
-   Paham konsep async dan retry/failed_jobs

---

## Struktur Studi Kasus Terintegrasi: Blog Platform with Admin Panel

Semua soal saling terkait dalam satu aplikasi blog yang kompleks.

-   Soal 1 → Database & Model (User, Post, Comment dengan relasi `hasMany`, `hasManyThrough`)
-   Soal 2 → Authorization (Middleware untuk role admin/author, Policy untuk Post)
-   Soal 3 → Repository Pattern + Service Layer + Unit Test dengan Mocking
-   Soal 4 → API dengan Dynamic Filter (Eloquent vs Query Builder performance comparison)
-   Soal 5 → Job Queue + Event System (Email notification async dengan retry mechanism)

### Migration & Models (Soal 1)

-   `database/migrations/2024_01_01_000001_create_users_table.php`
-   `database/migrations/2024_01_01_000002_create_posts_table.php`
-   `database/migrations/2024_01_01_000003_create_comments_table.php`
-   `app/Models/User.php` (dengan `hasManyThrough` untuk `postComments`)
-   `app/Models/Post.php` (dengan soft deletes & scopes)
-   `app/Models/Comment.php`
-   `database/seeders/BlogSeeder.php`

### Routes & Authorization (Soal 2)

-   `routes/web.php` (route group admin & author)
-   `app/Http/Middleware/CheckRole.php` (custom middleware)
-   `bootstrap/app.php` (register middleware alias)
-   `app/Policies/PostPolicy.php` (policy lengkap dengan publish method)
-   `app/Providers/AppServiceProvider.php`

### Repository & Service (Soal 3)

-   `app/Repositories/Contracts/PostRepositoryInterface.php`
-   `app/Repositories/PostRepository.php`
-   `app/Services/PostService.php` (business logic dengan event)
-   `app/Providers/RepositoryServiceProvider.php` (DI binding)
-   `bootstrap/providers.php`
-   `tests/Unit/Services/PostServiceTest.php` (6 test cases dengan Mockery)
-   `tests/Feature/Author/PostManagementTest.php`

### API & Query Optimization (Soal 4)

-   `app/Http/Controllers/Api/PostController.php` (3 approach: Eloquent, Query Builder, Hybrid)
-   `app/Http/Requests/PostFilterRequest.php` (validation)
-   `routes/api.php`
-   `app/Console/Commands/BenchmarkPostQuery.php`

### Queue & Events (Soal 5)

-   `app/Events/PostPublished.php`
-   `app/Events/CommentCreated.php`
-   `app/Listeners/SendPostPublishedNotification.php`
-   `app/Listeners/SendCommentNotification.php`
-   `app/Jobs/SendPostPublishedEmail.php` (dengan retry 3x & backoff)
-   `app/Jobs/SendNewCommentEmail.php`
-   `app/Mail/PostPublishedMail.php`
-   `app/Mail/NewCommentMail.php`
-   `app/Providers/EventServiceProvider.php`
-   Supervisor config untuk production

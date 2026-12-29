<?php

namespace Tests\Feature;

use App\Services\RbacPolicy;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AppRbacSessionTest extends TestCase
{
    public function test_guest_can_view_login_register_and_shop_but_not_admin(): void
    {
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/shop')->assertStatus(200);

        $this->get('/')->assertRedirect('/login');
        $this->get('/orders')->assertRedirect('/login');
        $this->get('/users')->assertRedirect('/login');
    }

    public function test_customer_login_sets_session_and_restricts_to_storefront(): void
    {
        $response = $this->post('/login', [
            'login' => 'khachhang1',
            'password' => '123456',
        ]);

        $response->assertRedirect('/shop');
        $response->assertSessionHas('username', 'khachhang1');
        $response->assertSessionHas('role', 'customer');

        $this->get('/shop')->assertStatus(200);
        $this->get('/shop/orders')->assertStatus(200);

        // Khách hàng bị chặn ở khu vực quản trị & nhân viên
        $this->get('/')->assertRedirect('/shop');
        $this->get('/orders/pos')->assertRedirect('/shop');
        $this->get('/users')->assertRedirect('/shop');
    }

    public function test_sales_login_sets_session_and_enforces_app_rbac(): void
    {
        $response = $this->post('/login', [
            'login' => 'sales',
            'password' => '123456',
        ]);

        $response->assertRedirect('/orders/pos');
        $response->assertSessionHas('username', 'sales');
        $response->assertSessionHas('role', 'sales');

        $this->get('/orders/pos')->assertStatus(200);
        $this->get('/orders')->assertStatus(200);
        $this->get('/rbac')->assertStatus(200);

        // Sales không có quyền vào Users hoặc xóa đơn hàng
        $this->get('/users')->assertRedirect('/orders/pos');
        $this->delete('/orders/999999')->assertSessionHas('error');
    }

    public function test_admin_login_can_access_users_and_app_rbac_matrix(): void
    {
        $response = $this->post('/login', [
            'login' => 'admin',
            'password' => '123456',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHas('username', 'admin');
        $response->assertSessionHas('role', 'admin');

        $this->get('/')->assertStatus(200);
        $this->get('/users')->assertStatus(200);
        $this->get('/rbac')->assertStatus(200);
        $this->get('/orders/pos')->assertStatus(200);

        // Chạy 12 bài test phân quyền ứng dụng
        $this->post('/rbac/test')->assertRedirect('/rbac')->assertSessionHas('rbac_test_results');
    }

    public function test_customer_registration_creates_user_and_customer_and_logs_in(): void
    {
        $suffix = (string) random_int(10000, 99999);
        $username = 'testcust_' . $suffix;
        $email = $username . '@example.com';

        try {
            $response = $this->post('/register', [
                'full_name' => 'Khách Kiểm Thử ' . $suffix,
                'user_name' => $username,
                'email' => $email,
                'phone' => '0999' . $suffix,
                'address' => '123 Test Street, Hà Nội',
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
            ]);

            $response->assertRedirect('/shop');
            $response->assertSessionHas('username', $username);
            $response->assertSessionHas('role', 'customer');

            $user = DB::table('users')->where('user_name', $username)->first();
            $this->assertNotNull($user);
            $this->assertSame('customer', $user->user_role);
            $this->assertTrue((bool) $user->is_active);

            $customer = DB::table('customers')->where('user_id', $user->user_id)->first();
            $this->assertNotNull($customer);
        } finally {
            // Dọn sạch dữ liệu test khỏi SQL Server (customers có trigger INSTEAD OF DELETE nên cần gỡ FK user_id trước)
            $user = DB::table('users')->where('user_name', $username)->first();
            if ($user) {
                $customer = DB::table('customers')->where('user_id', $user->user_id)->first();
                if ($customer) {
                    DB::table('phone_numbers')->where('customer_id', $customer->customer_id)->delete();
                    DB::table('customers')->where('customer_id', $customer->customer_id)->update(['user_id' => null, 'is_active' => 0]);
                }
                DB::table('users')->where('user_id', $user->user_id)->delete();
            }
        }
    }

    public function test_users_table_has_exact_seven_columns(): void
    {
        $columns = DB::select("
            SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = 'dbo' AND TABLE_NAME = 'users'
            ORDER BY ORDINAL_POSITION
        ");

        $names = array_map(fn ($c) => $c->COLUMN_NAME, $columns);

        $this->assertEqualsCanonicalizing([
            'user_id',
            'user_name',
            'user_password_hash',
            'full_name',
            'email',
            'user_role',
            'is_active',
        ], $names);
        $this->assertCount(7, $names);
    }

    public function test_rbac_policy_rules(): void
    {
        $this->assertCount(5, RbacPolicy::roles());
        $this->assertNull(RbacPolicy::roleInfo('director'));
        $this->assertTrue(RbacPolicy::can('customer', 'shop', 'create'));
        $this->assertFalse(RbacPolicy::can('customer', 'orders', 'read'));
        $this->assertTrue(RbacPolicy::can('admin', 'reports', 'read'));
        $this->assertTrue(RbacPolicy::can('warehouse', 'purchases', 'create'));
        $this->assertFalse(RbacPolicy::can('warehouse', 'ps', 'read'));
        $this->assertTrue(RbacPolicy::can('delivery', 'ps', 'update'));
        $this->assertFalse(RbacPolicy::can('delivery', 'ps', 'delete'));
    }

    public function test_customer_checkout_leaves_staff_id_null_and_on_duty_staff_can_assign(): void
    {
        $product = DB::table('products')->where('is_active', 1)->where('stock', '>=', 2)->first();
        $staff = DB::table('staffs')->where('is_active', 1)->first();
        $this->assertNotNull($product);
        $this->assertNotNull($staff);

        $orderId = null;

        try {
            // 1. Khách hàng đăng nhập, thêm giỏ hàng và đặt hàng
            $this->post('/login', ['login' => 'khachhang1', 'password' => '123456'])->assertRedirect('/shop');
            $this->post('/shop/cart/add', ['product_id' => $product->product_id, 'quantity' => 1])->assertRedirect();
            $this->post('/shop/checkout', [
                'order_address' => 'Test Online Order Address',
                'method' => 'COD',
            ])->assertRedirect('/shop/orders');

            $order = DB::table('orders')
                ->where('order_address', 'Test Online Order Address')
                ->orderByDesc('order_id')
                ->first();
            $this->assertNotNull($order);
            $orderId = (int) $order->order_id;
            $this->assertNull($order->staff_id);

            // View vw_order_summary vẫn hiển thị đơn khi staff_id NULL
            $summary = DB::table('vw_order_summary')->where('order_id', $orderId)->first();
            $this->assertNotNull($summary);
            $this->assertNull($summary->staff_id);
            $this->assertNull($summary->staff_name);

            // 2. Nhân viên bán hàng trực ca đăng nhập và điền mã nhân viên nhận đơn
            $this->post('/logout');
            $this->post('/login', ['login' => 'sales', 'password' => '123456'])->assertRedirect('/orders/pos');
            $this->get('/orders')->assertStatus(200)->assertSee('Chờ NV trực ca điền mã');
            $this->patch("/orders/{$orderId}/assign-staff", ['staff_id' => $staff->staff_id])
                ->assertSessionHas('success');

            $updated = DB::table('orders')->where('order_id', $orderId)->first();
            $this->assertSame((int) $staff->staff_id, (int) $updated->staff_id);
        } finally {
            if ($orderId !== null) {
                DB::table('payments')->where('order_id', $orderId)->delete();
                DB::table('order_details')->where('order_id', $orderId)->delete();
                DB::table('orders')->where('order_id', $orderId)->delete();
                DB::table('products')->where('product_id', $product->product_id)->increment('stock', 1);
            }
        }
    }
}

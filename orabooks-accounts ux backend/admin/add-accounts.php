<?php
  // Security check - prevent direct access
  if ( ! defined( 'ABSPATH' ) ) {
      exit;
  }

  class OraBooks_Add_Accounts {

      public static function render() {
        // Handle form submission
        global $wpdb;
        $table_name = $wpdb->prefix . 'orabooks_ac_accounts';

        $errors = [];
        $success_message = '';

        if ( isset( $_POST['add_account_submit'] ) ) {
            // Sanitize inputs
            $parent_account  = intval( $_POST['parent_account'] ?? 0 );
            $account_code    = sanitize_text_field( $_POST['account_code'] ?? '' );
            $account_name    = sanitize_text_field( $_POST['account_name'] ?? '' );
            $opening_balance = floatval( $_POST['opening_balance'] ?? 0 );
            $note            = sanitize_textarea_field( $_POST['note'] ?? '' );

            // Validation
            if ( empty( $account_code ) ) {
                $errors[] = 'Account Code is required.';
            }
            if ( empty( $account_name ) ) {
                $errors[] = 'Account Name is required.';
            }
            if ( ! is_numeric( $opening_balance ) ) {
                $errors[] = 'Opening Balance must be a number.';
            }
            
            //IPv4 Address of my pc and pc username
            $system_ip   = sanitize_text_field( getHostByName(getHostName()));
            $system_name = sanitize_text_field( gethostname() );
            // $system_ip   = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '' );
            // $system_name = sanitize_text_field( gethostname() );
            // If no errors, insert into DB
            if ( empty( $errors ) ) {
              $inserted = $wpdb->insert(
                $table_name,
                [
                    'parent_id'     => $parent_account,
                    'account_name'  => $account_name,
                    'account_code'  => $account_code,
                    'balance'       => $opening_balance,
                    'note'          => $note,
                    'created_date'  => date('Y-m-d'),
                    'created_time'  => current_time('mysql'),
                    'system_ip'     => $system_ip,
                    'system_name'   => $system_name,
                    'status'        => 1,
                ],
                [ '%d', '%s', '%s', '%f', '%s', '%s', '%s', '%s', '%d' ]
              );
              
              if ( $inserted ) {
                  $success_message = 'Account added successfully!';
              } else {
                  $errors[] = 'Account added failed.';
              }
            }
        }

        // Fetch parent accounts for dropdown
        $parent_accounts = $wpdb->get_results( "SELECT id, account_name FROM {$table_name} ORDER BY account_name ASC" );

        ?>
        <style>
          .add-account-container {
              display: flex;
              flex-wrap: wrap;
              gap: 30px;
              padding: auto;
          }
          .add-account-left, .add-account-right {
              flex: 1;
              min-width: 300px;
          }
          .add-account-right textarea {
              width: 70%;
              height: 100px;
              resize: vertical;
          }
          .center-submit {
              text-align: center;
              margin-top: 5px;
          }
      </style>
      <div class="wrap">
        <h1>Add New Account</h1>
        <hr />
        <?php if ( ! empty( $errors ) ) : ?>
            <div class="notice notice-error">
                <ul>
                    <?php foreach ( $errors as $error ) : ?>
                        <li><?php echo esc_html( $error ); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if ( ! empty( $success_message ) ) : ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo esc_html( $success_message ); ?></p>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <div class="add-account-container">
                <div class="add-account-left">
                    <table class="form-table">
                        <tr>
                            <th><label for="parent_account">Parent Account</label></th>
                            <td>
                                <select name="parent_account" id="parent_account" style="width: 100%;">
                                    <option value="0">— Select Parent Head —</option>
                                    <?php foreach ( $parent_accounts as $pa ) : ?>
                                        <option value="<?php echo esc_attr( $pa->id ); ?>">
                                            <?php echo esc_html( $pa->account_name ); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <th><label for="account_code">Account Code <span style="color:red">*</span></label></th>
                            <td><input type="text" name="account_code" id="account_code" required style="width: 76%;"></td>
                        </tr>

                        <tr>
                            <th><label for="account_name">Account Name <span style="color:red">*</span></label></th>
                            <td><input type="text" name="account_name" id="account_name" required style="width: 76%;"></td>
                        </tr>

                        <tr>
                            <th><label for="opening_balance">Opening Balance <span style="color:red">*</span></label></th>
                            <td><input type="number" step="0.01" name="opening_balance" id="opening_balance" required style="width: 76%;"></td>
                        </tr>
                    </table>
                </div>

                <div class="add-account-right">
                    <label for="note" style="vertical-align: top;"><strong>Note</strong></label>
                    <textarea name="note" id="note" placeholder="Enter notes here..."></textarea>
                </div>
            </div>
            <hr />
            <div class="center-submit">
                <?php submit_button( 'Add Account', 'primary', 'add_account_submit', false ); ?>
                <a href="<?php echo admin_url( 'admin.php?page=orabooks-view-accounts' ); ?>" class="button">Back to List</a>
            </div>
        </form>
      </div>
<?php
      }
  }
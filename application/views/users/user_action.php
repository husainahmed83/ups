<?php if(in_array($user->user_type, getCustomerTypeIds())){ ?>
    <a href="<?= base_url('user/viewUser/' . $user->id); ?>" class="btn btn-sm btn-primary mr-1" title="<?= $this->lang->line('view_user'); ?>">
        <i class="fa fa-eye"></i>
    </a>
<?php } 
  if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 10)) { ?>
    <a href="<?= base_url('users/edit/' . $user->id); ?>" class="btn btn-sm btn-primary mr-1" title="<?= $this->lang->line('edit_user'); ?>">
        <i class="fa fa-edit"></i>
    </a>
<?php } if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 84)) { ?>
    <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteusers" data-id="<?= $user->id; ?>">
        <i class="fa fa-trash" style="margin-top: -3px;"></i>
    </button>
<?php } ?>
<input type="hidden" name="users_userId" class="user_id_hidden" id="users_userId<?= $ct; ?>" value="<?= $user->id; ?>">
<?php if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 12)) { ?>
    <a href="javascript:void(0);" data-id="<?= $user->id; ?>" class="btn btn-sm btn-secondary user-role-btn"> <i class="fa fa-vcard-o"></i> </a>
<?php }
   if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 11)) {  
      if ($user->status == 1) { ?>
        <button type="button" name="deactivateUser" id="deactivateUser" class="btn btn-sm btn-success user_action" title="<?= $this->lang->line('block_user'); ?>">
            <i class="fa fa-toggle-on"></i>
        </button>
    <?php } else { ?>
        <button type="button" name="deactivateUser" id="deactivateUser" class="btn btn-sm btn-danger user_action" title="<?= $this->lang->line('activate_user'); ?>"> <i class="fa fa-toggle-off"></i> </button>
    <?php } } ?>
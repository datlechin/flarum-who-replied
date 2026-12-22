import Extend from 'flarum/common/extenders';
import app from 'flarum/admin/app';

export default [
  new Extend.Admin().setting(() => ({
    setting: 'datlechin-who-replied.limit',
    type: 'number',
    min: 1,
    label: app.translator.trans('datlechin-who-replied.admin.settings.limit_label'),
    help: app.translator.trans('datlechin-who-replied.admin.settings.limit_help'),
  })),
];

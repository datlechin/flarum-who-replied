import app from 'flarum/forum/app';

import addWhoRepliedButton from './addWhoRepliedButton';

app.initializers.add('datlechin-who-replied', () => {
  addWhoRepliedButton();
});

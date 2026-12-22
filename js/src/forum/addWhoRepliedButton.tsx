import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import CommentPost from 'flarum/forum/components/CommentPost';
import Button from 'flarum/common/components/Button';
import type ItemList from 'flarum/common/utils/ItemList';
import type Mithril from 'mithril';

import WhoRepliedModal from './components/WhoRepliedModal';

export default function addWhoRepliedButton() {
  extend(CommentPost.prototype, 'footerItems', function (items: ItemList<Mithril.Children>) {
    const post = this.attrs.post;
    const count = post.mentionedByCount() || 0;
    const limit = app.forum.attribute<number>('whoRepliedLimit');

    if (!count || count < limit || !app.forum.attribute('canSearchUsers')) return;

    items.add(
      'whoReplied',
      <Button className="Button Button--text" icon="fas fa-reply-all" onclick={() => app.modal.show(WhoRepliedModal, { post })}>
        {app.translator.trans('datlechin-who-replied.forum.post.who_replied_button')}
      </Button>
    );
  });
}

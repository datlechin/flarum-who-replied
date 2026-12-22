import app from 'flarum/forum/app';
import Modal, { type IInternalModalAttrs } from 'flarum/common/components/Modal';
import Avatar from 'flarum/common/components/Avatar';
import Button from 'flarum/common/components/Button';
import Form from 'flarum/common/components/Form';
import Link from 'flarum/common/components/Link';
import LoadingIndicator from 'flarum/common/components/LoadingIndicator';
import username from 'flarum/common/helpers/username';
import type Post from 'flarum/common/models/Post';
import type Mithril from 'mithril';

import WhoRepliedModalState from '../states/WhoRepliedModalState';

export interface IWhoRepliedModalAttrs extends IInternalModalAttrs {
  post: Post;
}

export default class WhoRepliedModal<CustomAttrs extends IWhoRepliedModalAttrs = IWhoRepliedModalAttrs> extends Modal<CustomAttrs> {
  users!: WhoRepliedModalState;

  oninit(vnode: Mithril.Vnode<CustomAttrs, this>) {
    super.oninit(vnode);

    this.users = new WhoRepliedModalState({
      filter: {
        repliedTo: this.attrs.post.id()!,
      },
    });

    this.users.refresh();
  }

  className() {
    return 'WhoRepliedModal Modal--small';
  }

  title() {
    return app.translator.trans('datlechin-who-replied.forum.who_replied.title');
  }

  content() {
    return (
      <>
        <div className="Modal-body">
          {this.users.isInitialLoading() ? (
            <LoadingIndicator />
          ) : (
            <ul className="WhoRepliedModal-list">
              {this.users.getPages().map((page) =>
                page.items.map((user) => (
                  <li>
                    <Link href={app.route.user(user)}>
                      <Avatar user={user} /> {username(user)}
                    </Link>
                  </li>
                ))
              )}
            </ul>
          )}
        </div>
        {this.users.hasNext() ? (
          <div className="Modal-footer">
            <Form className="Form--centered">
              <div className="Form-group">
                <Button className="Button Button--block" onclick={() => this.users.loadNext()} loading={this.users.isLoadingNext()}>
                  {app.translator.trans('datlechin-who-replied.forum.who_replied.load_more_button')}
                </Button>
              </div>
            </Form>
          </div>
        ) : null}
      </>
    );
  }
}

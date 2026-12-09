import Layout from '../components/layout';
import { getAllIds, getData } from '../lib/data';
import Head from 'next/head';
import utilStyles from '../styles/utils.module.scss';

export async function getStaticProps({ params }) {
  const postData = await getData(params.id);
  return {
    props: {
      postData,
    },
  };
}

export async function getStaticPaths() {
  const paths = await getAllIds();
  return {
    paths,
    fallback: false,
  };
}

export default function Post({ postData }) {
  return (
    <Layout>
      <Head>
        <title>{postData.title}</title>
      </Head>
      <article>
        <div className={utilStyles.detailHeader}>
          {postData.logo ? (
            <img
              className={utilStyles.detailLogo}
              src={postData.logo}
              alt={`${postData.title} logo`}
              width={96}
              height={96}
            />
          ) : null}
          <h2 className={utilStyles.headingXl}>{postData.title}</h2>
        </div>

        <dl className={utilStyles.metaList}>
          <dt>Version</dt>
          <dd>{postData.version}</dd>
          <dt>Language</dt>
          <dd>{postData.language}</dd>
          <dt>License</dt>
          <dd>{postData.license}</dd>
          {postData.homepage_url ? (
            <>
              <dt>Homepage</dt>
              <dd>
                <a href={postData.homepage_url} target="_blank" rel="noreferrer">
                  {postData.homepage_url}
                </a>
              </dd>
            </>
          ) : null}
        </dl>

        <p>{postData.description}</p>
      </article>
    </Layout>
  );
}
